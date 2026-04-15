<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;

/**
 * متحكم استعراض درجات الطالب - GradeController (لوحة الطالب)
 * 
 * يعرض التقرير الأكاديمي الشامل (كشف الدرجات) للطالب، ويشمل علامات 
 * أعمال السنة والامتحانات النهائية للفصلين الدراسيين، والمجموع العام، والنسبة.
 */
class GradeController extends Controller
{
    /**
     * حساب وعرض كشف درجات الطالب المجمع للعام الدراسي الحالي.
     */
    public function index()
    {
        $student = auth()->user()->student;
        $academic_year = \App\Models\Setting::getAllCached()['academic_year']['ar'] ?? date('Y');

        if (!$student) {
            return view('student.grades.index', ['gradeData' => [], 'grandTotal' => 0, 'maxPossible' => 0, 'percentage' => 0, 'rating' => '']);
        }

        // جلب المواد التي تمتلك درجات مُرصدة لهذا الطالب في السنة الأكاديمية الحالية
        $gradeSubjects = \App\Models\Subject::whereHas('grades', function ($q) use ($student, $academic_year) {
            $q->where('student_id', $student->id)->where('academic_year', $academic_year);
        })->get();

        $gradeData = [];
        $grandTotal = 0;
        $maxPossible = 0;

        foreach ($gradeSubjects as $subject) {
            // جلب وتنسيق الدراجات كاملة لهذه المادة (مفتاحها هو مزيج الفصل ونوع الاختبار)
            $allGrades = Grade::where('student_id', $student->id)
                ->where('subject_id', $subject->id)
                ->where('academic_year', $academic_year)
                ->get()
                ->keyBy(fn($g) => $g->semester . '_' . $g->exam_type);

            // حساب تجميعة أعمال السنة لكل فصل، و إجمالي الدرجات للمادة في السنة
            $sem1Monthly = Grade::calculateMonthlyTotal($student->id, $subject->id, '1', $academic_year);
            $sem2Monthly = Grade::calculateMonthlyTotal($student->id, $subject->id, '2', $academic_year);
            $yearTotal = Grade::calculateYearTotal($student->id, $subject->id, $academic_year);

            $gradeData[$subject->id] = [
                'subject' => $subject,
                'sem1_m1' => $allGrades->get('1_monthly_1')->grade ?? '-',
                'sem1_m2' => $allGrades->get('1_monthly_2')->grade ?? '-',
                'sem1_m3' => $allGrades->get('1_monthly_3')->grade ?? '-',
                'sem1_monthly' => $sem1Monthly,
                'sem1_final' => $allGrades->get('1_final')->grade ?? '-',
                'sem2_m1' => $allGrades->get('2_monthly_1')->grade ?? '-',
                'sem2_m2' => $allGrades->get('2_monthly_2')->grade ?? '-',
                'sem2_m3' => $allGrades->get('2_monthly_3')->grade ?? '-',
                'sem2_monthly' => $sem2Monthly,
                'sem2_final' => $allGrades->get('2_final')->grade ?? '-',
                'year_total' => $yearTotal,
            ];

            $grandTotal += $yearTotal;
            $maxPossible += 100;
        }

        $percentage = $maxPossible > 0 ? round(($grandTotal / $maxPossible) * 100, 1) : 0;
        $rating = Grade::getRating($percentage);

        return view('student.grades.index', compact('gradeData', 'grandTotal', 'maxPossible', 'percentage', 'rating'));
    }
}
