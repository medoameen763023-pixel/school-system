<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

/**
 * متحكم رصد وإدارة الدرجات - GradeController (لوحة المعلم)
 * 
 * الواجهة الأساسية للمعلم لإدخال ورصد درجات الطلاب في الامتحانات المختلفة
 * (أعمال شهر، نهائي)، مخصصة للاختيار حسب الشعُب والمواد المُسندة للمُعلم حصرياً.
 */
class GradeController extends Controller
{
    /**
     * عرض شاشة رصد الدرجات وقائمة الطلاب ضمن شعبة ومادة مختارة لإدخال علامتهم.
     */
    public function index(Request $request)
    {
        $teacher = auth()->user()->teacher;

        $teacher = auth()->user()->teacher;

        // جلب المواد والصفوف التي يملك المعلم صلاحية عليها (المسندة له) لتجنب التلاعب بالصفوف الأخرى
        if ($teacher) {
            $assignedSubjectIds = $teacher->subjects()->pluck('subjects.id')->unique();
            $assignedClassIds = $teacher->subjects()->pluck('teacher_subjects.class_id')->unique();
            $subjects = Subject::whereIn('id', $assignedSubjectIds)->get();
            $classes = SchoolClass::whereIn('id', $assignedClassIds)->with('sections')->get();
        } else {
            $subjects = collect();
            $classes = collect();
        }
        $students = collect();
        $grades = [];

        $selected_exam = $request->exam_type ?? 'monthly_1';
        $selected_semester = $request->semester ?? '1';
        $maxGrade = Grade::getMaxForType($selected_exam);

        if ($request->filled('section_id') && $request->filled('subject_id')) {
            // جلب قائمة الطلاب النشطين لتلك الشعبة المطلوبة
            $students = Student::where('section_id', $request->section_id)->where('status', 'active')->get();

            $settings = Setting::getAllCached();
            $academic_year = $settings['academic_year']['ar'] ?? date('Y');

            $grades = Grade::where('subject_id', $request->subject_id)
                ->whereIn('student_id', $students->pluck('id'))
                ->where('semester', $selected_semester)
                ->where('academic_year', $academic_year)
                ->when($request->exam_type, fn($q, $t) => $q->where('exam_type', $t))
                ->pluck('grade', 'student_id')
                ->toArray();
        }

        return view('teacher.grades.index', compact(
            'subjects', 'classes', 'students', 'grades',
            'selected_exam', 'selected_semester', 'maxGrade'
        ));
    }

    /**
     * التقاط الدرجات المدخلة للطلاب لصف ومادة معينة وتخزينها/تحديثها في قاعدة البيانات.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'exam_type' => 'required|in:monthly_1,monthly_2,monthly_3,final',
            'semester' => 'required|in:1,2',
            'grades' => 'required|array',
        ]);

        $teacher = auth()->user()->teacher;
        $maxGrade = Grade::getMaxForType($request->exam_type);

        $settings = Setting::getAllCached();
        $academic_year = $settings['academic_year']['ar'] ?? date('Y');

        foreach ($request->grades as $studentId => $gradeValue) {
            if ($gradeValue !== null && $gradeValue !== '') {
                // التأكد ألا تتجاوز العلامة المدخلة الحد العظمى المقرر لهذا الإختبار
                $gradeValue = min((float) $gradeValue, $maxGrade);
                Grade::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'subject_id' => $request->subject_id,
                        'exam_type' => $request->exam_type,
                        'semester' => $request->semester,
                        'academic_year' => $academic_year,
                    ],
                    [
                        'grade' => $gradeValue,
                        'max_grade' => $maxGrade,
                        'recorded_by' => $teacher ? $teacher->id : null,
                    ]
                );
            }
        }

        return back()->with('success', __('Saved successfully'));
    }
}
