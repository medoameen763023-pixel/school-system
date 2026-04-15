<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Services\WhatsAppService;
use App\Services\SmsService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

/**
 * متحكم الرسائل المشترك - SharedMessageController
 * 
 * نظام التراسل الداخلي والخارجي المشترك بين كافة أنواع المستخدمين.
 * يدعم الإرسال عبر 3 قنوات: رسالة داخلية، واتساب، ورسائل SMS.
 * يتيح الإرسال الفردي والجماعي (Bulk) لمجموعات المستخدمين.
 */
class SharedMessageController extends Controller
{
    /** خدمة الواتساب */
    protected WhatsAppService $whatsApp;

    /** خدمة الرسائل النصية */
    protected SmsService $sms;

    /** خدمة الإشعارات */
    protected NotificationService $notifications;

    /**
     * حقن التبعيات (Dependency Injection) للخدمات المطلوبة.
     */
    public function __construct(WhatsAppService $whatsApp, SmsService $sms, NotificationService $notifications)
    {
        $this->whatsApp = $whatsApp;
        $this->sms = $sms;
        $this->notifications = $notifications;
    }

    /**
     * عرض صندوق الوارد أو البريد المرسل للمستخدم الحالي (بنظام التبويبات).
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $tab = $request->get('tab', 'inbox');

        if ($tab === 'sent') {
            // جلب الرسائل المرسلة (الأصلية فقط، بدون الردود)
            $messages = Message::where('sender_id', $userId)
                ->whereNull('parent_id')
                ->with('receiver')
                ->withCount('replies')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            // جلب الرسائل الواردة (الأصلية فقط)
            $messages = Message::where('receiver_id', $userId)
                ->whereNull('parent_id')
                ->with('sender')
                ->withCount('replies')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        // حساب عدد الرسائل غير المقروءة في صندوق الوارد
        $unreadCount = Message::where('receiver_id', $userId)->where('is_read', false)->whereNull('parent_id')->count();

        return view('messages.index', compact('messages', 'tab', 'unreadCount'));
    }

    /**
     * شاشة إنشاء رسالة جديدة.
     * تحدد آلياً قائمة المستلمين المسموح للمستخدم الحالي بمراسلتهم بناءً على دوره.
     * تعرض خيارات الإرسال عبر القنوات المختلفة (داخلي، واتساب، SMS).
     */
    public function create()
    {
        $user = auth()->user();
        $role = $user->role;
        $recipients = collect();

        if ($role === 'admin') {
            // المدير يمكنه مراسلة أي شخص
            $recipients = User::where('id', '!=', $user->id)->orderBy('name')->get();

        } elseif ($role === 'teacher') {
            // المعلم يمكنه مراسلة الإدارة، باقي المعلمين، وأولياء أمور طلابه
            $adminUsers = User::where('role', 'admin')->get();
            $otherTeachers = User::where('role', 'teacher')->where('id', '!=', $user->id)->get();

            $teacher = Teacher::where('user_id', $user->id)->first();
            $parentUsers = collect();
            if ($teacher) {
                // جلب أولياء أمور الطلاب الذين يدرسهم هذا المعلم
                $classIds = $teacher->subjects()->pluck('teacher_subjects.class_id')->unique();
                $parentIds = \DB::table('parent_students')
                    ->whereIn('student_id', Student::whereIn('class_id', $classIds)->pluck('id'))
                    ->pluck('parent_id')->unique();
                $parentUsers = User::whereIn('id', $parentIds)->get();
            }

            $recipients = $adminUsers->merge($otherTeachers)->merge($parentUsers)->unique('id');

        } elseif ($role === 'student') {
            // الطالب يمكنه مراسلة الإدارة ومعلميه فقط
            $adminUsers = User::where('role', 'admin')->get();
            $student = Student::where('user_id', $user->id)->first();
            $teacherUsers = collect();
            if ($student) {
                $teacherIds = \DB::table('teacher_subjects')
                    ->where('class_id', $student->class_id)
                    ->pluck('teacher_id')->unique();
                $teacherUserIds = Teacher::whereIn('id', $teacherIds)->pluck('user_id');
                $teacherUsers = User::whereIn('id', $teacherUserIds)->get();
            }
            $recipients = $adminUsers->merge($teacherUsers)->unique('id');

        } elseif ($role === 'parent') {
            // ولي الأمر يمكنه مراسلة الإدارة ومعلمي أبنائه
            $adminUsers = User::where('role', 'admin')->get();
            $childrenIds = $user->children()->pluck('students.id');
            $classIds = Student::whereIn('id', $childrenIds)->pluck('class_id')->unique();
            $teacherIds = \DB::table('teacher_subjects')
                ->whereIn('class_id', $classIds)
                ->pluck('teacher_id')->unique();
            $teacherUserIds = Teacher::whereIn('id', $teacherIds)->pluck('user_id');
            $teacherUsers = User::whereIn('id', $teacherUserIds)->get();
            $recipients = $adminUsers->merge($teacherUsers)->unique('id');

        } else {
            $recipients = User::where('role', 'admin')->get();
        }

        // جلب حالة تفعيل خدمات الواتساب وSMS لعرض/إخفاء الخيارات (للمدراء فقط)
        $whatsappEnabled = ($role === 'admin') ? $this->whatsApp->isEnabled() : false;
        $smsEnabled = ($role === 'admin') ? $this->sms->isEnabled() : false;

        return view('messages.create', compact('recipients', 'whatsappEnabled', 'smsEnabled'));
    }

    /**
     * حفظ وإرسال رسالة جديدة عبر القنوات المحددة.
     * يدعم الإرسال الداخلي + واتساب + SMS في نفس الوقت.
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id'    => 'nullable|exists:users,id',
            'subject'        => 'required|string|max:255',
            'message'        => 'required|string',
            'send_whatsapp'  => 'nullable|boolean',
            'send_sms'       => 'nullable|boolean',
            'external_phone' => 'nullable|string|min:9|max:20',
        ]);
        $userRole = auth()->user()->role;
        
        // التحقق الأمني: فقط المدراء هم من يُسمح لهم بإرسال رسائل واتساب و SMS
        $sendWhatsapp = ($userRole === 'admin') ? $request->boolean('send_whatsapp') : false;
        $sendSms = ($userRole === 'admin') ? $request->boolean('send_sms') : false;
        
        $externalPhone = $request->external_phone;
        $deliveryStatus = 'none';
        $deliveryNotes = null;

        // ═══ تحديد رقم الهاتف المستهدف ═══
        $targetPhone = $externalPhone;

        // إذا تم اختيار مستلم داخلي، نجلب رقم هاتفه
        if ($request->receiver_id && !$targetPhone) {
            $receiver = User::find($request->receiver_id);
            $targetPhone = $receiver->phone ?? null;
        }

        // ═══ إنشاء الرسالة الداخلية (إن وُجد مستلم داخلي) ═══
        $msg = null;
        if ($request->receiver_id) {
            $msg = Message::create([
                'sender_id'       => auth()->id(),
                'receiver_id'     => $request->receiver_id,
                'subject'         => $request->subject,
                'message'         => $request->message,
                'send_whatsapp'   => $sendWhatsapp,
                'send_sms'        => $sendSms,
                'external_phone'  => $externalPhone,
                'delivery_status' => 'pending',
            ]);

            // إطلاق إشعار داخلي فوري للمستلم
            $receiver = User::find($request->receiver_id);
            $senderName = auth()->user()->name ?? auth()->user()->full_name_ar ?? 'مستخدم';
            $this->notifications->notifyNewMessage($msg, $receiver, $senderName);
        }

        // ═══ إرسال واتساب (إن تم التفعيل وتوفر رقم الهاتف) ═══
        if ($sendWhatsapp && $targetPhone) {
            $senderName = auth()->user()->name ?? 'الإدارة';
            $sent = $this->whatsApp->sendCustomMessage($targetPhone, $request->message, $senderName);
            $deliveryStatus = $sent ? 'sent' : 'failed';
            $deliveryNotes = $sent ? 'تم إرسال واتساب بنجاح' : 'فشل إرسال واتساب';
        }

        // ═══ إرسال SMS (إن تم التفعيل وتوفر رقم الهاتف) ═══
        if ($sendSms && $targetPhone) {
            $sent = $this->sms->send($targetPhone, $request->message);
            // تحديث حالة التسليم إذا لم يكن واتساب قد حدّثها بالفعل
            if ($deliveryStatus === 'none') {
                $deliveryStatus = $sent ? 'sent' : 'failed';
            }
            $deliveryNotes .= $sent ? ' | تم إرسال SMS بنجاح' : ' | فشل إرسال SMS';
        }

        // ═══ إرسال لرقم خارجي فقط (بدون مستلم داخلي) ═══
        if (!$request->receiver_id && $externalPhone && ($sendWhatsapp || $sendSms)) {
            $msg = Message::create([
                'sender_id'       => auth()->id(),
                'receiver_id'     => auth()->id(), // المرسل نفسه (لأرشفة الرسالة)
                'subject'         => $request->subject,
                'message'         => $request->message,
                'send_whatsapp'   => $sendWhatsapp,
                'send_sms'        => $sendSms,
                'external_phone'  => $externalPhone,
                'delivery_status' => $deliveryStatus,
                'delivery_notes'  => $deliveryNotes,
            ]);
        }

        // تحديث حالة التسليم في الرسالة المحفوظة
        if ($msg && ($sendWhatsapp || $sendSms)) {
            $msg->update([
                'delivery_status' => $deliveryStatus,
                'delivery_notes'  => trim($deliveryNotes),
            ]);
        }

        return redirect()->route('messages.index', ['tab' => 'sent'])->with('success', __('تم إرسال الرسالة بنجاح'));
    }

    /**
     * قراءة رسالة وعرض محتواها مع سلسلة الردود (المحادثة).
     * يقوم النظام أوتوماتيكياً بتحديث حالة الرسالة كـ "مقروءة" للمستلم.
     */
    public function show(Message $message)
    {
        // التحقق من أن المستخدم الحالي طرف في المحادثة
        if ($message->sender_id !== auth()->id() && $message->receiver_id !== auth()->id()) {
            abort(403);
        }

        // تعليم الرسالة كمقروءة
        if ($message->receiver_id === auth()->id() && !$message->is_read) {
            $message->update(['is_read' => true, 'read_at' => now()]);
        }

        // تعليم كل الردود غير المقروءة كمقروءة أيضاً
        if ($message->replies) {
            $message->replies()
                ->where('receiver_id', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);
        }

        // تحميل بيانات المحادثة الكاملة
        $message->load(['sender', 'receiver', 'replies.sender', 'replies.receiver']);

        return view('messages.show', compact('message'));
    }

    /**
     * إرسال رد ضمن المحادثة الحالية.
     * يدعم أيضاً الإرسال عبر واتساب/SMS إذا كانت الرسالة الأصلية مرسلة بهذه القنوات.
     */
    public function reply(Request $request, Message $message)
    {
        // التحقق من أن المستخدم طرف في المحادثة
        if ($message->sender_id !== auth()->id() && $message->receiver_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        // تحديد المستلم (الطرف الآخر في المحادثة)
        $receiverId = $message->sender_id === auth()->id() ? $message->receiver_id : $message->sender_id;

        // تحديد معرّف الرسالة الجذرية (لتسلسل المحادثة)
        $parentId = $message->parent_id ?? $message->id;

        // إنشاء الرد
        $reply = Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $receiverId,
            'subject'     => 'Re: ' . ($message->parent ? $message->parent->subject : $message->subject),
            'message'     => $request->message,
            'parent_id'   => $parentId,
        ]);

        // إطلاق إشعار داخلي فوري للمستلم بالرد الجديد
        $receiver = User::find($receiverId);
        $senderName = auth()->user()->name ?? auth()->user()->full_name_ar ?? 'مستخدم';
        $this->notifications->notifyNewMessage($reply, $receiver, $senderName);

        // إرسال واتساب إذا كانت الرسالة الأصلية مفعّلة للواتساب والمستلم لديه رقم
        if ($message->send_whatsapp && $receiver->phone) {
            $this->whatsApp->sendCustomMessage($receiver->phone, $request->message, $senderName);
        }

        // التوجيه لصفحة المحادثة
        return redirect()->route('messages.show', $parentId)->with('success', __('تم إرسال الرد بنجاح'));
    }

    /**
     * عرض شاشة الإرسال الجماعي (Bulk Send).
     * متاح فقط لدور المدير لتجنب الإسبام.
     */
    public function bulkCreate()
    {
        // التحقق من أن المستخدم مدير
        if (auth()->user()->role !== 'admin') {
            abort(403, 'الإرسال الجماعي متاح للمدير فقط');
        }

        // جلب الصفوف مع الشعب لاختيار المجموعة المستهدفة
        $classes = SchoolClass::with('sections')->orderBy('level')->get();

        // حالة تفعيل الخدمات الخارجية
        $whatsappEnabled = $this->whatsApp->isEnabled();
        $smsEnabled = $this->sms->isEnabled();

        return view('messages.bulk', compact('classes', 'whatsappEnabled', 'smsEnabled'));
    }

    /**
     * تنفيذ الإرسال الجماعي لأولياء أمور صف أو شعبة محددة.
     * يُرسل الرسالة عبر القنوات المحددة (داخلي + واتساب + SMS).
     */
    public function bulkSend(Request $request)
    {
        // التحقق من أن المستخدم مدير
        if (auth()->user()->role !== 'admin') {
            abort(403, 'الإرسال الجماعي متاح للمدير فقط');
        }

        $request->validate([
            'target_type'   => 'required|in:class,section,role',
            'class_id'      => 'nullable|exists:classes,id',
            'section_id'    => 'nullable|exists:sections,id',
            'target_role'   => 'nullable|in:teacher,student,parent,all',
            'subject'       => 'required|string|max:255',
            'message'       => 'required|string',
            'send_internal' => 'nullable|boolean',
            'send_whatsapp' => 'nullable|boolean',
            'send_sms'      => 'nullable|boolean',
        ]);

        $sendInternal = $request->boolean('send_internal', true);
        $sendWhatsapp = $request->boolean('send_whatsapp');
        $sendSms = $request->boolean('send_sms');

        // ═══ تحديد المستلمين المستهدفين ═══
        $targetUsers = collect();
        $targetPhones = [];

        if ($request->target_type === 'role') {
            // إرسال لفئة كاملة (كل المعلمين، كل الطلاب، كل أولياء الأمور)
            $query = User::where('id', '!=', auth()->id());
            if ($request->target_role !== 'all') {
                $query->where('role', $request->target_role);
            }
            $targetUsers = $query->get();

        } elseif ($request->target_type === 'class' || $request->target_type === 'section') {
            // إرسال لأولياء أمور صف أو شعبة
            $studentQuery = Student::query();
            
            if ($request->section_id) {
                $studentQuery->where('section_id', $request->section_id);
            } elseif ($request->class_id) {
                $studentQuery->where('class_id', $request->class_id);
            }

            $studentIds = $studentQuery->pluck('id');

            // جلب أولياء الأمور المرتبطين بالطلاب
            $parentIds = \DB::table('parent_students')
                ->whereIn('student_id', $studentIds)
                ->pluck('parent_id')
                ->unique();

            $targetUsers = User::whereIn('id', $parentIds)->get();
        }

        // جلب أرقام الهواتف للمستلمين
        foreach ($targetUsers as $user) {
            if ($user->phone) {
                $targetPhones[] = $user->phone;
            }
        }

        $sentCount = 0;
        $whatsappCount = 0;
        $smsCount = 0;

        // ═══ الإرسال الداخلي (رسالة لكل مستلم) ═══
        if ($sendInternal) {
            foreach ($targetUsers as $user) {
                Message::create([
                    'sender_id'       => auth()->id(),
                    'receiver_id'     => $user->id,
                    'subject'         => $request->subject,
                    'message'         => $request->message,
                    'send_whatsapp'   => $sendWhatsapp,
                    'send_sms'        => $sendSms,
                    'delivery_status' => 'sent',
                ]);

                // إشعار داخلي لكل مستلم
                $senderName = auth()->user()->name ?? 'الإدارة';
                $this->notifications->sendToUser($user, $request->subject, $request->message, 'info', '/messages');

                $sentCount++;
            }
        }

        // ═══ إرسال واتساب جماعي ═══
        if ($sendWhatsapp && count($targetPhones) > 0) {
            $results = $this->whatsApp->sendBulkMessage($targetPhones, $request->message);
            $whatsappCount = count(array_filter($results));
        }

        // ═══ إرسال SMS جماعي ═══
        if ($sendSms && count($targetPhones) > 0) {
            $results = $this->sms->sendBulk($targetPhones, $request->message);
            $smsCount = count(array_filter($results));
        }

        // بناء رسالة النتيجة
        $resultMsg = "✅ تم الإرسال الجماعي | ";
        if ($sendInternal) $resultMsg .= "📨 داخلي: {$sentCount} | ";
        if ($sendWhatsapp) $resultMsg .= "💬 واتساب: {$whatsappCount} | ";
        if ($sendSms) $resultMsg .= "📱 SMS: {$smsCount} | ";

        return redirect()->route('messages.index', ['tab' => 'sent'])->with('success', trim($resultMsg, ' |'));
    }
}
