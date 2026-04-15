<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerformancePrediction;
use App\Models\PerformanceAlert;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Setting;
use App\Services\PerformancePredictionService;
use Illuminate\Http\Request;

/**
 * متحكم التنبؤ بالأداء الأكاديمي - PerformancePredictionController
 *
 * يدير واجهة عرض التنبؤات ولوحة الإنذار المبكر للإدارة والمعلمين.
 * يتيح تشغيل التحليل يدوياً وعرض نتائجه مع تصفية حسب الصف والمادة ومستوى الخطر.
 */
class PerformancePredictionController extends Controller
{
    /**
     * عرض لوحة التنبؤات الرئيسية.
     * تعرض جميع التنبؤات مع إمكانية التصفية حسب الصف ومستوى الخطر.
     *
     * @param Request $request الطلب الوارد مع معاملات التصفية
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // جلب إعدادات الفصل والسنة الدراسية
        $academicYear = Setting::where('key', 'academic_year')->value('value_ar') ?? date('Y');
        $semester = Setting::where('key', 'current_semester')->value('value_ar') ?? '1';

        // بناء الاستعلام مع التصفية
        $query = PerformancePrediction::with(['student.schoolClass', 'student.section', 'subject'])
            ->where('academic_year', $academicYear)
            ->where('semester', $semester);

        // تصفية حسب مستوى الخطر
        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        // تصفية حسب الصف
        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        // تصفية حسب الشعبة
        if ($request->filled('section_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('section_id', $request->section_id);
            });
        }

        // ترتيب: الأعلى خطورة أولاً
        $allPredictions = $query->orderBy('risk_score', 'desc')->get();

        // تجميع التنبؤات حسب الطالب (كل طالب ومواده مجمّعة معاً)
        $groupedPredictions = $allPredictions->groupBy('student_id')->map(function ($studentPredictions) {
            // حساب أعلى مؤشر خطر للطالب (لترتيب الطلاب)
            $maxRisk = $studentPredictions->max('risk_score');
            // حساب أعلى مستوى خطر
            $riskOrder = ['critical' => 4, 'high' => 3, 'medium' => 2, 'low' => 1];
            $maxRiskLevel = $studentPredictions->sortByDesc(function ($p) use ($riskOrder) {
                return $riskOrder[$p->risk_level] ?? 0;
            })->first()->risk_level;

            return (object) [
                'student' => $studentPredictions->first()->student,
                'predictions' => $studentPredictions->sortByDesc('risk_score'),
                'max_risk_score' => $maxRisk,
                'max_risk_level' => $maxRiskLevel,
                'subjects_count' => $studentPredictions->count(),
                'high_risk_count' => $studentPredictions->whereIn('risk_level', ['high', 'critical'])->count(),
            ];
        })->sortByDesc('max_risk_score')->values();

        // إحصائيات سريعة للوحة
        $stats = [
            'total' => PerformancePrediction::where('academic_year', $academicYear)->where('semester', $semester)->count(),
            'critical' => PerformancePrediction::where('academic_year', $academicYear)->where('semester', $semester)->where('risk_level', 'critical')->count(),
            'high' => PerformancePrediction::where('academic_year', $academicYear)->where('semester', $semester)->where('risk_level', 'high')->count(),
            'medium' => PerformancePrediction::where('academic_year', $academicYear)->where('semester', $semester)->where('risk_level', 'medium')->count(),
            'low' => PerformancePrediction::where('academic_year', $academicYear)->where('semester', $semester)->where('risk_level', 'low')->count(),
            'unacknowledged' => PerformancePrediction::where('academic_year', $academicYear)->where('semester', $semester)->unacknowledged()->highRisk()->count(),
            'students_count' => $groupedPredictions->count(),
        ];

        // جلب الصفوف للتصفية
        $classes = SchoolClass::all();

        return view('admin.predictions.index', compact('groupedPredictions', 'stats', 'classes', 'academicYear', 'semester'));
    }

    /**
     * عرض تفاصيل تنبؤ محدد مع العوامل المؤثرة.
     *
     * @param PerformancePrediction $prediction التنبؤ المطلوب
     * @return \Illuminate\View\View
     */
    public function show(PerformancePrediction $prediction)
    {
        // تحميل العلاقات اللازمة
        $prediction->load(['student.schoolClass', 'student.section', 'subject', 'alerts.user']);

        return view('admin.predictions.show', compact('prediction'));
    }

    /**
     * تشغيل التحليل الكامل لجميع الطلاب.
     * يستدعي خدمة التنبؤ لتحليل جميع الطلاب الفعّالين.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function runAnalysis()
    {
        $service = new PerformancePredictionService();
        $stats = $service->runFullAnalysis();

        $message = "تم تحليل {$stats['total_students']} طالب. ";
        $message .= "تم إنشاء {$stats['predictions_created']} تنبؤ. ";

        if ($stats['critical_count'] > 0) {
            $message .= "⚠️ {$stats['critical_count']} طالب في حالة حرجة! ";
        }
        if ($stats['high_risk_count'] > 0) {
            $message .= "🔴 {$stats['high_risk_count']} طالب بخطر عالي. ";
        }

        $message .= "تم إرسال {$stats['alerts_sent']} تنبيه للمعلمين.";

        return redirect()->route('admin.predictions.index')
            ->with('success', $message);
    }

    /**
     * تحليل طالب واحد فقط.
     *
     * @param int $studentId معرّف الطالب
     * @return \Illuminate\Http\RedirectResponse
     */
    public function analyzeStudent($studentId)
    {
        $service = new PerformancePredictionService();
        $predictions = $service->analyzeStudent($studentId);

        $count = count($predictions);
        $highRisk = collect($predictions)->whereIn('risk_level', ['high', 'critical'])->count();

        $message = "تم تحليل الطالب في {$count} مادة.";
        if ($highRisk > 0) {
            $message .= " ⚠️ {$highRisk} مادة بمستوى خطر عالي!";
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * تأكيد الاطلاع مع ملاحظات وخطة متابعة.
     * يسجّل ملاحظات المعلم، الإجراء المتخذ، وتاريخ المراجعة القادم.
     * يُرسل إشعار لولي الأمر إذا طُلب ذلك.
     *
     * @param Request $request الطلب الوارد مع البيانات
     * @param PerformancePrediction $prediction التنبؤ المراد تأكيده
     * @return \Illuminate\Http\RedirectResponse
     */
    public function acknowledge(Request $request, PerformancePrediction $prediction)
    {
        // التحقق من البيانات المدخلة
        $request->validate([
            'teacher_notes' => 'nullable|string|max:2000',
            'action_taken' => 'nullable|string|max:500',
            'follow_up_date' => 'nullable|date|after_or_equal:today',
            'notify_parent' => 'nullable|boolean',
        ]);

        // تحديث بيانات التأكيد والمتابعة
        $updateData = [
            'is_acknowledged' => true,
            'acknowledged_by' => auth()->id(),
            'acknowledged_at' => now(),
            'status' => 'under_review', // تحويل الحالة إلى "قيد المعالجة"
            'teacher_notes' => $request->teacher_notes,
            'action_taken' => $request->action_taken,
        ];

        // إضافة تاريخ المراجعة إذا تم تحديده
        if ($request->filled('follow_up_date')) {
            $updateData['follow_up_date'] = $request->follow_up_date;
        }

        $prediction->update($updateData);

        // تحديد جميع التنبيهات المرتبطة كمقروءة
        PerformanceAlert::where('prediction_id', $prediction->id)
            ->where('user_id', auth()->id())
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        // إرسال إشعار لولي الأمر إذا طُلب ذلك
        if ($request->notify_parent) {
            $this->notifyParent($prediction);
        }

        return redirect()->back()->with('success', 'تم تأكيد الاطلاع بنجاح وتحويل الحالة إلى "قيد المعالجة".');
    }

    /**
     * تحديث حالة المتابعة (قيد المعالجة → تمت المعالجة).
     *
     * @param Request $request الطلب الوارد
     * @param PerformancePrediction $prediction التنبؤ
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, PerformancePrediction $prediction)
    {
        $request->validate([
            'status' => 'required|in:new,under_review,resolved',
            'resolution_note' => 'nullable|string|max:1000',
        ]);

        $prediction->update([
            'status' => $request->status,
        ]);

        // إضافة ملاحظة تلقائية عند تغيير الحالة
        if ($request->filled('resolution_note')) {
            $this->appendFollowUpNote($prediction, $request->resolution_note, $request->status);
        }

        $statusLabels = ['new' => 'جديد', 'under_review' => 'قيد المعالجة', 'resolved' => 'تمت المعالجة'];
        $label = $statusLabels[$request->status] ?? $request->status;

        return redirect()->back()->with('success', "تم تحديث الحالة إلى \"{$label}\" بنجاح.");
    }

    /**
     * إضافة ملاحظة متابعة جديدة على تنبؤ معين.
     *
     * @param Request $request الطلب الوارد
     * @param PerformancePrediction $prediction التنبؤ
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addFollowUpNote(Request $request, PerformancePrediction $prediction)
    {
        $request->validate([
            'note' => 'required|string|max:1000',
        ]);

        $this->appendFollowUpNote($prediction, $request->note, 'follow_up');

        return redirect()->back()->with('success', 'تمت إضافة ملاحظة المتابعة بنجاح.');
    }

    /**
     * إلحاق ملاحظة متابعة بسجل التنبؤ.
     * يُخزّن كـ JSON array يحتوي على التاريخ والمستخدم والنص والنوع.
     *
     * @param PerformancePrediction $prediction التنبؤ
     * @param string $note نص الملاحظة
     * @param string $type نوع الملاحظة
     */
    private function appendFollowUpNote(PerformancePrediction $prediction, string $note, string $type): void
    {
        $notes = $prediction->follow_up_notes ?? [];
        $notes[] = [
            'note' => $note,
            'type' => $type,
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'created_at' => now()->format('Y-m-d H:i'),
        ];
        $prediction->update(['follow_up_notes' => $notes]);
    }

    /**
     * إرسال إشعار لأولياء أمور الطالب.
     * يبحث عن أولياء الأمور المرتبطين بالطالب عبر جدول parent_students
     * ويُرسل لهم إشعاراً يفيد بأن المدرسة تتابع أداء ابنهم.
     *
     * @param PerformancePrediction $prediction التنبؤ
     */
    private function notifyParent(PerformancePrediction $prediction): void
    {
        // جلب الطالب مع أولياء أموره (علاقة كثير لكثير عبر parent_students)
        $student = $prediction->student()->with('parents')->first();
        if (!$student) return;

        // جلب أولياء الأمور من العلاقة
        $parentUsers = $student->parents;
        if ($parentUsers->isEmpty()) return;

        // إرسال الإشعار لكل ولي أمر
        $riskLabels = ['critical' => 'حرج', 'high' => 'عالي', 'medium' => 'متوسط', 'low' => 'منخفض'];
        $riskLabel = $riskLabels[$prediction->risk_level] ?? 'غير محدد';
        $subjectName = $prediction->subject->name_ar ?? 'عدة مواد';

        $notificationService = new \App\Services\NotificationService();

        foreach ($parentUsers as $parentUser) {
            $notificationService->sendToUser(
                $parentUser,
                "متابعة أداء الطالب: {$student->full_name_ar}",
                "نُحيطكم علماً بأن المدرسة تتابع أداء الطالب/ة {$student->full_name_ar} في مادة {$subjectName}. مستوى المتابعة: {$riskLabel}. نعمل مع فريقنا التعليمي على تقديم الدعم اللازم. نرجو التواصل مع إدارة المدرسة لمزيد من التفاصيل.",
                'info',
                route('admin.predictions.show', $prediction)
            );
        }

        // تسجيل أن ولي الأمر تم إشعاره
        $prediction->update([
            'parent_notified' => true,
            'parent_notified_at' => now(),
        ]);
    }

    /**
     * إرسال إشعار مخصص لولي أمر الطالب.
     * يسمح بإرسال رسائل إيجابية، تحذيرية، أو إعلامية مخصصة.
     *
     * @param Request $request الطلب الوارد
     * @param PerformancePrediction $prediction التنبؤ
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendCustomNotification(Request $request, PerformancePrediction $prediction)
    {
        $request->validate([
            'notification_title' => 'required|string|max:200',
            'notification_message' => 'required|string|max:2000',
            'notification_type' => 'required|in:success,info,warning',
        ]);

        // جلب الطالب وأولياء أموره
        $student = $prediction->student()->with('parents')->first();
        if (!$student || $student->parents->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد ولي أمر مرتبط بهذا الطالب.');
        }

        $notificationService = new \App\Services\NotificationService();
        $sentCount = 0;

        foreach ($student->parents as $parentUser) {
            $notificationService->sendToUser(
                $parentUser,
                $request->notification_title,
                $request->notification_message,
                $request->notification_type,
                route('admin.predictions.show', $prediction)
            );
            $sentCount++;
        }

        // تسجيل الإشعار في ملاحظات المتابعة
        $typeLabels = ['success' => 'إيجابي ✅', 'info' => 'إعلامي ℹ️', 'warning' => 'تحذيري ⚠️'];
        $this->appendFollowUpNote(
            $prediction,
            "تم إرسال إشعار ({$typeLabels[$request->notification_type]}) لولي الأمر: {$request->notification_title}",
            'parent_notification'
        );

        // تحديث حالة الإشعار
        $prediction->update([
            'parent_notified' => true,
            'parent_notified_at' => now(),
        ]);

        return redirect()->back()->with('success', "تم إرسال الإشعار بنجاح لـ {$sentCount} ولي أمر.");
    }
}
