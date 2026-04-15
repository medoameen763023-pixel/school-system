<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use App\Models\Homework;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * متحكم تقرير الطالب الفردي - StudentReportController
 * 
 * يختص باستخراج تقرير شامل للطالب (Report Card/شهادة الطالب)، يحتوي على كافة
 * درجاته مقسمة حسب الفصول الدراسية والأشهر، بالإضافة لسجل حضوره وتقاريره التراكمية.
 */
class StudentReportController extends Controller
{
    /**
     * عرض قائمة الطلاب المتاحين لاستخراج تقاريرهم.
     */
    public function index()
    {
        $students = Student::with('user', 'schoolClass', 'section')->where('status', 'active')->get();
        return view('admin.reports.students', compact('students'));
    }

    /**
     * استخراج وتوليد التقرير الشامل للطالب المحدد.
     * يعتمد على تجميع الدرجات لكل مادة، حساب المجاميع والنسبة المئوية، ودمج إحصائية الحضور.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $student = Student::with(['user', 'schoolClass', 'section'])->findOrFail($request->student_id);

        // جلب الإعدادات والعام الدراسي لحساب درجات العام الحالي فقط
        $setting = Setting::getAllCached();
        $academic_year = $setting['academic_year']['ar'] ?? date('Y');

        // جلب المواد التي يمتلك الطالب درجات بها خلال هذا العام
        $gradeSubjects = Subject::whereHas('grades', function ($q) use ($student, $academic_year) {
            $q->where('student_id', $student->id)->where('academic_year', $academic_year);
        })->get();

        $gradeData = [];
        $grandTotal = 0;
        $maxPossible = 0;

        // تجميع النتائج لكل مادة دراسية على حدة
        foreach ($gradeSubjects as $subject) {
            $allGrades = Grade::where('student_id', $student->id)
                ->where('subject_id', $subject->id)
                ->where('academic_year', $academic_year)
                ->get()
                ->keyBy(fn($g) => $g->semester . '_' . $g->exam_type);

            // تجميع المجاميع لكل فصل دراسي وللعام كاملاً
            $sem1Total = Grade::calculateSemesterTotal($student->id, $subject->id, '1', $academic_year);
            $sem2Total = Grade::calculateSemesterTotal($student->id, $subject->id, '2', $academic_year);
            $yearTotal = Grade::calculateYearTotal($student->id, $subject->id, $academic_year);

            $gradeData[$subject->id] = [
                'subject' => $subject,
                'sem1_m1' => $allGrades->get('1_monthly_1')->grade ?? '-',
                'sem1_m2' => $allGrades->get('1_monthly_2')->grade ?? '-',
                'sem1_m3' => $allGrades->get('1_monthly_3')->grade ?? '-',
                'sem1_monthly' => Grade::calculateMonthlyTotal($student->id, $subject->id, '1', $academic_year),
                'sem1_final' => $allGrades->get('1_final')->grade ?? '-',
                'sem1_total' => $sem1Total,
                'sem2_m1' => $allGrades->get('2_monthly_1')->grade ?? '-',
                'sem2_m2' => $allGrades->get('2_monthly_2')->grade ?? '-',
                'sem2_m3' => $allGrades->get('2_monthly_3')->grade ?? '-',
                'sem2_monthly' => Grade::calculateMonthlyTotal($student->id, $subject->id, '2', $academic_year),
                'sem2_final' => $allGrades->get('2_final')->grade ?? '-',
                'sem2_total' => $sem2Total,
                'year_total' => $yearTotal,
            ];

            $grandTotal += $yearTotal;
            $maxPossible += Grade::MAX_TOTAL;
        }

        $percentage = $maxPossible > 0 ? round(($grandTotal / $maxPossible) * 100, 1) : 0;
        $rating = Grade::getRating($percentage);

        // إحصائية الحضور والغياب للطالب خلال العام
        $attendanceStats = Attendance::where('attendable_type', Student::class)
            ->where('attendable_id', $student->id)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $present = $attendanceStats['present'] ?? 0;
        $absent = $attendanceStats['absent'] ?? 0;
        $late = $attendanceStats['late'] ?? 0;
        $excused = $attendanceStats['excused'] ?? 0;
        $total = $present + $absent + $late + $excused;
        $attendancePct = $total > 0 ? round(($present / $total) * 100, 1) : 0;

        // جلب قائمة المواد المقررة على صف الطالب (لعرضها حتى وإن لم يرصد لها درجات)
        $subjects = Subject::whereIn('id',
            DB::table('teacher_subjects')->where('class_id', $student->class_id)->pluck('subject_id')
        )->get();

        // ── جلب الجدول الدراسي الخاص بالطالب ──
        $timetableData = \App\Models\Timetable::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->where('semester', Setting::where('key', 'current_semester')->value('value_' . app()->getLocale()) ?? '1')
            ->where('academic_year', $academic_year)
            ->with(['subject', 'teacher'])
            ->get();

        $timetable = [];
        foreach ($timetableData as $entry) {
            $timetable[$entry->day_of_week][$entry->period_number] = $entry;
        }

        return view('admin.reports.student-report-pdf', compact(
            'student', 'gradeData', 'academic_year', 'grandTotal', 'maxPossible', 'percentage', 'rating', 'subjects',
            'present', 'absent', 'late', 'excused', 'total', 'attendancePct', 'timetable'
        ));
    }
}
