<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreMessageRequest;
use Illuminate\Support\Facades\DB;

/**
 * متحكم المراسلات الداخلية - MessageController
 * 
 * نظام صندوق بريد داخلي يسمح بمراسلة المستخدمين (المدراء، المعلمين، الطلاب، أولياء الأمور).
 * يتيح إرسال واستقبال الرسائل وإدارة البريد الوارد والصادر.
 */
class MessageController extends Controller
{
    /**
     * عرض صندوق الوارد والصادر.
     */
    public function index()
    {
        $userId = Auth::id();
        
        // جلب الرسائل المستلمة (صندوق الوارد)
        $receivedMessages = Message::where('receiver_id', $userId)
                                   ->with('sender')
                                   ->latest()
                                   ->paginate(10, ['*'], 'inbox_page');

        // جلب الرسائل المرسلة (البريد الصادر)
        $sentMessages = Message::where('sender_id', $userId)
                               ->with('receiver')
                               ->latest()
                               ->paginate(10, ['*'], 'sent_page');

        return view('admin.messages.index', compact('receivedMessages', 'sentMessages'));
    }

    /**
     * عرض نموذج كتابة رسالة جديدة واختيار المستقبل.
     */
    public function create()
    {
        // جلب قوائم المستخدمين للتواصل معهم (مصنفة حسب الأدوار)
        // ملاحظة: في الأنظمة الكبيرة يفضل استخدام بحث AJAX بدلاً من جلب الجميع
        $admins = User::where('role', 'admin')->where('id', '!=', Auth::id())->get();
        $teachers = User::where('role', 'teacher')->where('id', '!=', Auth::id())->get();
        // قد يكون عدد الطلاب وأولياء الأمور كبيراً جداً، ولكن سنقوم بجلبهم حالياً للعرض أو نحددهم.
        $students = User::where('role', 'student')->limit(50)->get(); 
        $parents = User::where('role', 'parent')->limit(50)->get();

        return view('admin.messages.create', compact('admins', 'teachers', 'students', 'parents'));
    }

    /**
     * إرسال الرسالة وتسجيلها في قاعدة البيانات.
     */
    public function store(StoreMessageRequest $request)
    {
        $message = new Message();
        $message->sender_id = Auth::id();
        $message->receiver_id = $request->receiver_id;
        $message->receiver_type = 'individual';
        $message->subject = $request->subject;
        $message->message = $request->message;
        $message->sent_at = now();
        $message->save();

        return redirect()->route('admin.messages.index')->with('success', __('Message sent successfully.'));
    }

    /**
     * عرض تفاصيل الرسالة ومحتواها.
     * وتحديدها كمقروءة (Read) إذا كان المستخدم الحالي هو المستقبل.
     */
    public function show($id)
    {
        $message = Message::findOrFail($id);

        // التحقق الأمني: منع أي شخص من قراءة رسائل غير مرسلة له أو لم يرسلها هو
        if ($message->sender_id != Auth::id() && $message->receiver_id != Auth::id()) {
            abort(403);
        }

        // تغيير حالة الرسالة لتصبح "مقروءة" إذا فتحها المستقبل
        if ($message->receiver_id == Auth::id() && !$message->is_read) {
            $message->is_read = true;
            $message->read_at = now();
            $message->save();
        }

        return view('admin.messages.show', compact('message'));
    }

    /**
     * حذف الرسالة نهائياً للمستخدم الحالي.
     */
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        if ($message->sender_id != Auth::id() && $message->receiver_id != Auth::id()) {
            abort(403);
        }
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', __('Message deleted.'));
    }
}
