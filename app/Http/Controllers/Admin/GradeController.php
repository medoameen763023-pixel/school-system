<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGradeRequest;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Teacher;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم إدارة درجات الطلاب - GradeController
 * 
 * هو المتحكم الأساسي لإدارة تقييم الطلاب. يتعامل مع:
 * - رصد وتعديل الدرجات للاختبارات المختلفة (شهري، نصفي، نهائي).
 * - عرض وتصدير سجل الدرجات المجمع (Grade Sheet).
 * - إصدار وطباعة كشف الدرجات الفردي للطالب (Report Card).
 */
class GradeController extends Controller
{
    /**
     * عرض شاشة رصد الدرجات مع فلاتر البحث والفرز.
     * يمكن عرض درجات اختبار محدد (مثال: الشهر الأول)، 
     * أو عرض "كشف درجات تفصيلي" يجمع درجات الفصل بالكامل أو السنة.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Grade::class);

        $classes = SchoolClass::all();
        $subjects = Subject::all();

        $selected_class   = $request->class_id;
        $selected_section = $request->section_id;
        $selected_subject = $request->subject_id;
        $selected_exam    = $request->exam_type;
        $selected_semester = $request->semester ?? '1';

        $students = [];
        $grades   = [];

        if ($selected_class && $selected_section && $selected_subject && $selected_exam) {
            $students = Student::with(['user'])->where('class_id', $selected_class)
                               ->where('section_id', $selected_section)
                               ->get();

            $studentIds = $students->pluck('id')->toArray();
            if (!empty($studentIds)) {
                // في حالة اختيار عرض "مجمع" بدل اختبار واحد (كشف تفصيلي)
                if (in_array($selected_exam, ['all_semester_1', 'all_both'])) {
                    $setting = Setting::getAllCached();
                    $academicYear = $setting['academic_year']['ar'] ?? date('Y');

                    // ✅ تحميل جميع الدرجات دفعة واحدة (استعلام واحد بدلاً من N×7)
                    $allGradesByStudent = Grade::loadAllForStudents($studentIds, (int) $selected_subject, $academicYear);

                    $transcript = [];
                    foreach ($students as $student) {
                        $studentGrades = $allGradesByStudent->get($student->id, collect());
                        $keyedGrades = $studentGrades->keyBy(fn($g) => $g->semester . '_' . $g->exam_type);

                        $row = [
                            'student' => $student,
                            'sem1_m1' => $keyedGrades->get('1_monthly_1')?->grade,
                            'sem1_m2' => $keyedGrades->get('1_monthly_2')?->grade,
                            'sem1_m3' => $keyedGrades->get('1_monthly_3')?->grade,
                            'sem1_monthly' => round(Grade::calculateMonthlyTotalFromCollection($studentGrades, '1'), 2),
                            'sem1_final' => $keyedGrades->get('1_final')?->grade,
                            'sem1_total' => round(Grade::calculateSemesterTotalFromCollection($studentGrades, '1'), 2),
                        ];

                        if ($selected_exam === 'all_both') {
                            $row['sem2_m1'] = $keyedGrades->get('2_monthly_1')?->grade;
                            $row['sem2_m2'] = $keyedGrades->get('2_monthly_2')?->grade;
                            $row['sem2_m3'] = $keyedGrades->get('2_monthly_3')?->grade;
                            $row['sem2_monthly'] = round(Grade::calculateMonthlyTotalFromCollection($studentGrades, '2'), 2);
                            $row['sem2_final'] = $keyedGrades->get('2_final')?->grade;
                            $row['sem2_total'] = round(Grade::calculateSemesterTotalFromCollection($studentGrades, '2'), 2);
                            $row['year_total'] = round(Grade::calculateYearTotalFromCollection($studentGrades), 2);
                        }

                        $transcript[] = $row;
                    }

                    // استخراج الدرجات من قاعدة البيانات إن وجدت
                    $grades = collect($transcript)->filter(fn($r) => $r['sem1_total'] > 0 || ($r['year_total'] ?? 0) > 0)->values();
                } else {
                    // نوع اختبار واحد
                    $query = Grade::with(['student', 'subject', 'teacher'])
                        ->where('subject_id', $selected_subject)
                        ->whereIn('student_id', $studentIds)
                        ->where('exam_type', $selected_exam)
                        ->where('semester', $selected_semester);

                    $grades = $query->orderBy('student_id')->get();
                }
            }
        }

        // معالجة طلب تصدير درجات الاختبار كملف Excel/CSV
        if ($request->has('export') && $request->export === 'csv' && !empty($grades) && !in_array($selected_exam, ['all_semester_1', 'all_both'])) {
            return $this->exportCsv($grades, $students);
        }

        $maxGrade = in_array($selected_exam, ['all_semester_1', 'all_both']) ? 0 : Grade::getMaxForType($selected_exam ?? 'monthly_1');

        return view('admin.grades.index', compact(
            'classes', 'subjects', 'students', 'grades',
            'selected_class', 'selected_section', 'selected_subject',
            'selected_exam', 'selected_semester', 'maxGrade'
        ))->with('transcript', $transcript ?? []);
    }

    /**
     * حفظ التعديلات على درجات الطلاب (حفظ جماعي).
     * يتحقق من عدم تجاوز الدرجة المدخلة للحد الأقصى المسموح به لنوع الاختبار.
     */
    public function store(StoreGradeRequest $request)
    {
        $this->authorize('create', Grade::class);
        $validated = $request->validated();
        $recorderId = $this->getRecorderId();
        $maxGrade = Grade::getMaxForType($validated['exam_type']);
        $setting = Setting::getAllCached();
        $academicYear = $setting['academic_year']['ar'] ?? date('Y');

        foreach ($validated['grades'] as $student_id => $score) {
            if ($score !== null && $score !== '') {
                // التأكد من أن الدرجة لا تتجاوز الحد الأقصى لهذا النوع من الاختبارات
                $score = min((float) $score, $maxGrade);

                Grade::updateOrCreate(
                    [
                        'student_id'   => $student_id,
                        'subject_id'   => $validated['subject_id'],
                        'exam_type'    => $validated['exam_type'],
                        'semester'     => $validated['semester'],
                        'academic_year'=> $academicYear,
                    ],
                    [
                        'grade'       => $score,
                        'max_grade'   => $maxGrade,
                        'recorded_by' => $recorderId,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', __('Grades saved successfully.'));
    }

    public function update(Request $request, Grade $grade)
    {
        $this->authorize('update', $grade);
        $maxGrade = Grade::getMaxForType($grade->exam_type);

        $request->validate([
            'grade'     => 'required|numeric|min:0|max:' . $maxGrade,
            'max_grade' => 'required|numeric|min:1|max:' . $maxGrade,
            'notes'     => 'nullable|string|max:500',
        ]);

        $grade->update([
            'grade'     => min($request->grade, $maxGrade),
            'max_grade' => $request->max_grade,
            'notes'     => $request->notes,
        ]);

        return redirect()->back()->with('success', __('Grade updated successfully.'));
    }

    public function destroy(Grade $grade)
    {
        $this->authorize('delete', $grade);
        $grade->delete();
        return redirect()->back()->with('success', __('Grade deleted successfully.'));
    }

    /**
     * واجهة "سجل الدرجات الشامل" (Grade Sheet).
     * تبني مصفوفة متقاطعة (Matrix) تجمع كل الطلاب في الصف/الشعبة مقابل كل المواد
     * وتسهل تصدير السجل للطباعة أو إلى ملف إكسل.
     */
    public function gradeSheet(Request $request)
    {
        $this->authorize('viewAny', Grade::class);

        $classes = SchoolClass::all();
        $selected_class   = $request->class_id;
        $selected_section = $request->section_id;
        $selected_semester = $request->semester ?? '1';

        $setting = Setting::getAllCached();
        $academic_year = $setting['academic_year']['ar'] ?? date('Y');

        $students = collect();
        $subjects = collect();
        $gradeData = [];

        if ($selected_class && $selected_section) {
            $students = Student::with(['user'])->where('class_id', $selected_class)
                               ->where('section_id', $selected_section)
                               ->get();

            // الحصول على جميع المواد التي لها درجات لهؤلاء الطلاب
            $studentIds = $students->pluck('id')->toArray();
            $subjects = Subject::whereHas('grades', function ($q) use ($studentIds, $academic_year) {
                $q->whereIn('student_id', $studentIds)
                  ->where('academic_year', $academic_year);
            })->get();

            // إذا لم توجد أي درجات مسجلة بعد، نجلب المواد المرتبطة بهذا الصف
            if ($subjects->isEmpty()) {
                $subjects = Subject::whereHas('classes', function ($q) use ($selected_class) {
                    $q->where('classes.id', $selected_class);
                })->get();
            }

            // ✅ تحميل جميع الدرجات لكل الطلاب وكل المواد دفعة واحدة (استعلام واحد)
            $allGradesGrouped = Grade::loadAllForStudentsAllSubjects($studentIds, $academic_year);

            // بناء مصفوفة بيانات الدرجات (حساب في الذاكرة بدون استعلامات إضافية)
            foreach ($students as $student) {
                foreach ($subjects as $subject) {
                    $key = $student->id . '_' . $subject->id;
                    $studentSubjectGrades = $allGradesGrouped->get($key, collect());
                    $keyedGrades = $studentSubjectGrades->keyBy(fn($g) => $g->semester . '_' . $g->exam_type);

                    $gradeData[$student->id][$subject->id] = [
                        'grades' => $keyedGrades,
                        'sem1_monthly' => Grade::calculateMonthlyTotalFromCollection($studentSubjectGrades, '1'),
                        'sem1_final' => $keyedGrades->get('1_final')->grade ?? 0,
                        'sem1_total' => Grade::calculateSemesterTotalFromCollection($studentSubjectGrades, '1'),
                        'sem2_monthly' => Grade::calculateMonthlyTotalFromCollection($studentSubjectGrades, '2'),
                        'sem2_final' => $keyedGrades->get('2_final')->grade ?? 0,
                        'sem2_total' => Grade::calculateSemesterTotalFromCollection($studentSubjectGrades, '2'),
                        'year_total' => Grade::calculateYearTotalFromCollection($studentSubjectGrades),
                    ];
                }
            }
        }

        // وضع الطباعة
        if ($request->has('export') && $request->export === 'pdf') {
            return view('admin.grades.sheet', compact(
                'classes', 'students', 'subjects', 'gradeData',
                'academic_year', 'selected_class', 'selected_section', 'selected_semester'
            ))->with('print_mode', true);
        }

        // تصدير إلى Excel
        if ($request->has('export') && $request->export === 'excel') {
            $headers = [
                "Content-type"        => "application/vnd.ms-excel; charset=utf-8",
                "Content-Disposition" => "attachment; filename=grades_sheet_" . date('Ymd_His') . ".xls",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            
            return response()->view('admin.grades.excel_sheet', compact(
                'students', 'subjects', 'gradeData', 'academic_year',
                'selected_class', 'selected_section', 'selected_semester'
            ), 200, $headers);
        }

        return view('admin.grades.sheet', compact(
            'classes', 'students', 'subjects', 'gradeData',
            'academic_year', 'selected_class', 'selected_section', 'selected_semester'
        ))->with('print_mode', false);
    }

    /**
     * عرض وتوليد بطاقة تقرير درجات الطالب (الشهادة الفردية - Report Card).
     * تجمع تفاصيل درجات الفصول والشهور بملف (PDF/Web) مناسب للطباعة لولي الأمر.
     */
    public function reportCard(Student $student)
    {
        $student->load(['user', 'schoolClass', 'section']);

        $setting = Setting::getAllCached();
        $academic_year = $setting['academic_year']['ar'] ?? date('Y');

        $subjects = Subject::whereHas('grades', function ($q) use ($student, $academic_year) {
            $q->where('student_id', $student->id)->where('academic_year', $academic_year);
        })->get();

        $gradeData = [];
        $grandTotal = 0;
        $maxPossible = 0;

        // ✅ تحميل جميع درجات الطالب لكل المواد دفعة واحدة (استعلام واحد)
        $allStudentGrades = Grade::where('student_id', $student->id)
            ->where('academic_year', $academic_year)
            ->get()
            ->groupBy('subject_id');

        foreach ($subjects as $subject) {
            $subjectGrades = $allStudentGrades->get($subject->id, collect());
            $keyedGrades = $subjectGrades->keyBy(fn($g) => $g->semester . '_' . $g->exam_type);

            $sem1Total = Grade::calculateSemesterTotalFromCollection($subjectGrades, '1');
            $sem2Total = Grade::calculateSemesterTotalFromCollection($subjectGrades, '2');
            $yearTotal = Grade::calculateYearTotalFromCollection($subjectGrades);

            $gradeData[$subject->id] = [
                'subject' => $subject,
                'grades' => $keyedGrades,
                'sem1_m1' => $keyedGrades->get('1_monthly_1')->grade ?? '-',
                'sem1_m2' => $keyedGrades->get('1_monthly_2')->grade ?? '-',
                'sem1_m3' => $keyedGrades->get('1_monthly_3')->grade ?? '-',
                'sem1_monthly' => Grade::calculateMonthlyTotalFromCollection($subjectGrades, '1'),
                'sem1_final' => $keyedGrades->get('1_final')->grade ?? '-',
                'sem1_total' => $sem1Total,
                'sem2_m1' => $keyedGrades->get('2_monthly_1')->grade ?? '-',
                'sem2_m2' => $keyedGrades->get('2_monthly_2')->grade ?? '-',
                'sem2_m3' => $keyedGrades->get('2_monthly_3')->grade ?? '-',
                'sem2_monthly' => Grade::calculateMonthlyTotalFromCollection($subjectGrades, '2'),
                'sem2_final' => $keyedGrades->get('2_final')->grade ?? '-',
                'sem2_total' => $sem2Total,
                'year_total' => $yearTotal,
            ];

            $grandTotal += $yearTotal;
            $maxPossible += Grade::MAX_TOTAL;
        }

        $percentage = $maxPossible > 0 ? round(($grandTotal / $maxPossible) * 100, 1) : 0;
        $rating = Grade::getRating($percentage);

        return view('pdf.grade_report', compact(
            'student', 'gradeData', 'academic_year',
            'grandTotal', 'maxPossible', 'percentage', 'rating'
        ));
    }

    private function exportCsv($grades, $students)
    {
        $locale = app()->getLocale();
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=grades_export_' . date('Y-m-d') . '.csv',
        ];

        $callback = function () use ($grades, $locale) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, [__('Student'), __('Subject'), __('Exam Type'), __('Grade'), __('Max Grade'), '%', __('Notes')]);

            foreach ($grades as $g) {
                $studentName = $g->student ? $g->student->{'full_name_' . $locale} : '';
                $subjectName = $g->subject ? $g->subject->{'name_' . $locale} : '';
                $pct = $g->max_grade > 0 ? round(($g->grade / $g->max_grade) * 100, 1) : 0;

                fputcsv($file, [
                    $studentName,
                    $subjectName,
                    __($g->exam_type),
                    $g->grade,
                    $g->max_grade,
                    $pct . '%',
                    $g->notes ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getRecorderId()
    {
        if (Auth::user()->role == 'teacher') {
            $teacher = Teacher::where('user_id', Auth::id())->first();
            return $teacher ? $teacher->id : null;
        }
        $teacher = Teacher::first();
        return $teacher?->id;
    }
}
