<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\WeeklyPlan;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;

/**
 * متحكم التقارير اليومية للإدارة - DailyReportController
 * 
 * يمنح الإدارة نظرة شاملة (Dashboard مصغرة) عن سير اليوم الدراسي.
 * يجمع إحصائيات حضور المعلمين، تحقق حضور الطلاب، الاختبارات المجدولة لليوم،
 * ويعرض التقارير اليومية المرفوعة من المعلمين للإدارة.
 */
class DailyReportController extends Controller
{
    /**
     * عرض لوحة التقرير اليومي الشامل للإدارة.
     * يجلب بيانات اليوم المحدد (أو اليوم الحالي افتراضياً).
     */
    public function index(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));

        // إحصائيات حضور وانصراف المعلمين لليوم المحدد
        $teacherTotal = Teacher::where('status', 'active')->count();
        $teacherPresent = Attendance::where('attendable_type', Teacher::class)
            ->where('date', $date)->where('status', 'present')->count();
        $teacherAbsent = Attendance::where('attendable_type', Teacher::class)
            ->where('date', $date)->where('status', 'absent')->count();
        $teacherLate = Attendance::where('attendable_type', Teacher::class)
            ->where('date', $date)->where('status', 'late')->count();

        // التحقق مما إذا كان قد تم أخذ غياب الطلاب لهذا اليوم
        // (يكفي وجود سجل واحد لإثبات بدء عملية التحضير)
        $studentAttendanceRecorded = Attendance::where('attendable_type', Student::class)
            ->where('date', $date)->exists();

        // اختبارات اليوم (مع التقاط الأخطاء تحسباً لأي مشكلة في الجدول)
        try {
            $todayExams = ExamSchedule::where('exam_date', $date)->with('subject', 'schoolClass')->get();
        } catch (\Exception $e) {
            $todayExams = collect();
        }

        // الطلبات المعلقة (إجازات لم يُبت فيها، وخطط أسبوعية تنتظر الموافقة)
        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();
        $pendingPlans = WeeklyPlan::where('status', 'submitted')->count();

        // التقارير اليومية المكتوبة بصيغة نصية من المعلمين للإدارة
        $reports = DailyReport::with(['teacher', 'schoolClass', 'section', 'subject'])
            ->where('report_date', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $teachers = Teacher::all();
        $classes = SchoolClass::all();

        // تحويل التاريخ إلى يوم من أيام الأسبوع بالعربية (مثل: الأحد، الإثنين)
        $dayName = \Carbon\Carbon::parse($date)->locale('ar')->translatedFormat('l');

        return view('admin.daily-reports.index', compact(
            'date', 'dayName',
            'teacherTotal', 'teacherPresent', 'teacherAbsent', 'teacherLate',
            'studentAttendanceRecorded', 'todayExams',
            'pendingLeaves', 'pendingPlans',
            'reports', 'teachers', 'classes'
        ));
    }

    /**
     * عرض تفاصيل تقرير يومي محدد رفعه معلم عبر صفحة مخصصة.
     */
    public function show(DailyReport $dailyReport)
    {
        $dailyReport->load(['teacher', 'schoolClass', 'section', 'subject']);
        return view('admin.daily-reports.show', compact('dailyReport'));
    }
}
