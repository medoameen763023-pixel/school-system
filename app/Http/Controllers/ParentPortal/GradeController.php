<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;

/**
 * متحكم استعراض درجات الأبناء - GradeController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر استعراض التقرير الأكاديمي (كشف الدرجات) لكل ابن من أبنائه،
 * شاملاً تفاصيل درجات أعمال السنة والامتحانات النهائية ونسبة النجاح.
 */
class GradeController extends Controller
{
    /**
     * حساب وعرض كشوف الدرجات الشاملة لكافة التقيمات والاختبارات لجميع أبناء ولي الأمر.
     */
    public function index()
    {
        $user = auth()->user();
        $parent = $user; // Or however the parent user relationship works
        $students = $parent ? $parent->children : collect();
        // جلب السنة الأكاديمية الحالية من إعدادات النظام
        $academic_year = \App\Models\Setting::getAllCached()['academic_year']['ar'] ?? date('Y');
        
        $gradesData = [];

        foreach ($students as $student) {
            $gradeSubjects = \App\Models\Subject::whereHas('grades', function ($q) use ($student, $academic_year) {
                $q->where('student_id', $student->id)->where('academic_year', $academic_year);
            })->get();

            $studentGradeData = [];
            $grandTotal = 0;
            $maxPossible = 0;

            foreach ($gradeSubjects as $subject) {
                $allGrades = Grade::where('student_id', $student->id)
                    ->where('subject_id', $subject->id)
                    ->where('academic_year', $academic_year)
                    ->get()
                    ->keyBy(fn($g) => $g->semester . '_' . $g->exam_type);

                $sem1Monthly = Grade::calculateMonthlyTotal($student->id, $subject->id, '1', $academic_year);
                $sem2Monthly = Grade::calculateMonthlyTotal($student->id, $subject->id, '2', $academic_year);
                $yearTotal = Grade::calculateYearTotal($student->id, $subject->id, $academic_year);

                $studentGradeData[$subject->id] = [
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

            $gradesData[$student->id] = [
                'student' => $student,
                'data' => $studentGradeData,
                'grandTotal' => $grandTotal,
                'maxPossible' => $maxPossible,
                'percentage' => $percentage,
                'rating' => $rating
            ];
        }

        return view('parent.grades.index', compact('gradesData', 'students'));
    }
}
