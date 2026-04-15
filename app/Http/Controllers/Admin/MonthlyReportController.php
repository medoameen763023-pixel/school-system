<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Homework;
use App\Models\LeaveRequest;
use App\Models\Student;
use App\Models\Section;
use App\Models\SchoolClass;
use App\Models\ExamSchedule;
use App\Models\WeeklyPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

/**
 * متحكم التقرير الشهري الشامل - MonthlyReportController
 * 
 * يختص بتجميع وعرض ملخص كامل للأداء خلال شهر محدد، يشمل:
 * الحضور والغياب (للشُعب)، الواجبات المنشورة، طلبات الإجازات، الامتحانات المنفذة، وخطط الأسبوع المعطاة.
 */
class MonthlyReportController extends Controller
{
    /**
     * عرض صفحة التقرير الشهري (واجهة ويب).
     * يجمع ويبني الإحصائيات لجميع المؤشرات وعرضها مبوبة.
     */
    public function index(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        $totalDays = $startDate->diffInWeekdays($endDate);

        // جلب جميع الشُعب (Sections) مع صفوفها لتقسيم الإحصائية عليها
        $sections = Section::with('schoolClass')->get();

        // إحصائيات حضور الطلاب لكل شعبة
        $attendanceStats = [];
        foreach ($sections as $section) {
            $studentIds = Student::where('section_id', $section->id)->where('status', 'active')->pluck('id');

            if ($studentIds->isEmpty()) continue;

            $present = Attendance::where('attendable_type', Student::class)
                ->whereIn('attendable_id', $studentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'present')->count();

            $absent = Attendance::where('attendable_type', Student::class)
                ->whereIn('attendable_id', $studentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'absent')->count();

            $late = Attendance::where('attendable_type', Student::class)
                ->whereIn('attendable_id', $studentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'late')->count();

            $total = $present + $absent + $late;
            $pct = $total > 0 ? round(($present / $total) * 100, 1) : 0;

            $attendanceStats[] = [
                'section' => $section,
                'total_students' => $studentIds->count(),
                'total_days' => $total,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'percentage' => $pct,
            ];
        }

        // ملخص عام وباقي الإحصائيات للشهر المختار
        $homeworkCount = Homework::whereBetween('created_at', [$startDate, $endDate])->count();
        $leaveCount = LeaveRequest::whereBetween('created_at', [$startDate, $endDate])->count();
        $approvedLeaves = LeaveRequest::whereBetween('created_at', [$startDate, $endDate])->where('status', 'approved')->count();
        $rejectedLeaves = LeaveRequest::whereBetween('created_at', [$startDate, $endDate])->where('status', 'rejected')->count();
        $pendingLeaves = LeaveRequest::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count();

        try {
            $examCount = ExamSchedule::whereBetween('exam_date', [$startDate, $endDate])->count();
        } catch (\Exception $e) {
            $examCount = 0;
        }

        try {
            $weeklyPlanCount = WeeklyPlan::whereBetween('created_at', [$startDate, $endDate])->count();
        } catch (\Exception $e) {
            $weeklyPlanCount = 0;
        }

        // حساب إجمالي أيام الغياب/الحضور/التأخير لكامل المدرسة
        $totalAbsent = collect($attendanceStats)->sum('absent');
        $totalPresent = collect($attendanceStats)->sum('present');
        $totalLate = collect($attendanceStats)->sum('late');

        // إجمالي أيام العمل الفعلية في الشهر
        $workingDays = $totalDays;

        $monthName = $startDate->locale('ar')->translatedFormat('F');

        return view('admin.reports.monthly', compact(
            'month', 'year', 'monthName', 'attendanceStats',
            'homeworkCount', 'leaveCount', 'examCount', 'weeklyPlanCount',
            'approvedLeaves', 'rejectedLeaves', 'pendingLeaves',
            'totalAbsent', 'totalPresent', 'totalLate', 'workingDays'
        ));
    }

    /**
     * تصدير التقرير الشهري نفسه كملف بصيغة PDF للطباعة أو الأرشفة.
     */
    public function pdf(Request $request)
    {
        // استخدام نفس آلية الجلب المستخدمة في index
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $sections = Section::with('schoolClass')->get();
        $attendanceStats = [];

        foreach ($sections as $section) {
            $studentIds = Student::where('section_id', $section->id)->where('status', 'active')->pluck('id');
            if ($studentIds->isEmpty()) continue;

            $present = Attendance::where('attendable_type', Student::class)
                ->whereIn('attendable_id', $studentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'present')->count();

            $absent = Attendance::where('attendable_type', Student::class)
                ->whereIn('attendable_id', $studentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'absent')->count();

            $late = Attendance::where('attendable_type', Student::class)
                ->whereIn('attendable_id', $studentIds)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'late')->count();

            $total = $present + $absent + $late;
            $pct = $total > 0 ? round(($present / $total) * 100, 1) : 0;

            $attendanceStats[] = [
                'section' => $section,
                'total_students' => $studentIds->count(),
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'percentage' => $pct,
            ];
        }

        $homeworkCount = Homework::whereBetween('created_at', [$startDate, $endDate])->count();
        $leaveCount = LeaveRequest::whereBetween('created_at', [$startDate, $endDate])->count();
        $approvedLeaves = LeaveRequest::where('status', 'approved')->whereBetween('created_at', [$startDate, $endDate])->count();
        $rejectedLeaves = LeaveRequest::where('status', 'rejected')->whereBetween('created_at', [$startDate, $endDate])->count();
        $pendingLeaves = LeaveRequest::where('status', 'pending')->whereBetween('created_at', [$startDate, $endDate])->count();
        $totalPresent = collect($attendanceStats)->sum('present');
        $totalAbsent = collect($attendanceStats)->sum('absent');
        $totalLate = collect($attendanceStats)->sum('late');
        $monthName = $startDate->locale('ar')->translatedFormat('F');

        return view('admin.reports.monthly-pdf', compact(
            'month', 'year', 'monthName', 'attendanceStats',
            'homeworkCount', 'leaveCount',
            'approvedLeaves', 'rejectedLeaves', 'pendingLeaves',
            'totalAbsent', 'totalPresent', 'totalLate'
        ));
    }
}
