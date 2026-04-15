<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\GradeArchive;
use App\Models\Student;

/**
 * متحكم أرشيف الدرجات - GradeArchiveController
 * 
 * يتيح للإدارة الاطلاع على السجل الأكاديمي التاريخي للطلاب.
 * يجمع الدرجات المؤرشفة من السنوات السابقة ويعرضها مجمعة حسب السنة الدراسية.
 */
class GradeArchiveController extends Controller
{
    /**
     * عرض قائمة الطلاب الذين يمتلكون سجلات درجات مؤرشفة في النظام.
     * يدعم البحث بالاسم والفلترة حسب الصف الحالي.
     */
    public function index(Request $request)
    {
        $classes = SchoolClass::with('sections')->get();
        
        $query = Student::whereHas('gradeArchives');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }
        if ($request->filled('student_name')) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name_ar', 'like', '%' . $request->student_name . '%')
                  ->orWhere('full_name_en', 'like', '%' . $request->student_name . '%')
                  ->orWhere('student_id', 'like', '%' . $request->student_name . '%');
            });
        }

        $students = $query->paginate(15)->withQueryString();

        return view('admin.grade_archives.index', compact('students', 'classes'));
    }

    /**
     * عرض الأرشيف الأكاديمي المفصل لطالب محدد.
     * يجلب الدرجات التاريخية ويبني مصفوفة درجات مرتبة حسب السنة الدراسية والفصل والمادة.
     */
    public function show($studentId)
    {
        $student = Student::findOrFail($studentId);
        
        // الحصول على جميع الدرجات المؤرشفة للطالب
        $archives = GradeArchive::with('subject')
            ->where('student_id', $student->id)
            ->orderBy('academic_year', 'desc')
            ->orderBy('semester')
            ->orderBy('subject_id')
            ->get();

        if ($archives->isEmpty()) {
            return redirect()->route('admin.grade-archives.index')
                ->with('error', __('لا توجد درجات مؤرشفة لهذا الطالب.'));
        }

        // جلب سجل ترفيعات الطالب لمعرفة في أي صف كان يدرس خلال كل سنة سابقة
        $promotions = \App\Models\StudentPromotion::with('fromClass')
            ->where('student_id', $student->id)
            ->get()
            ->keyBy('academic_year');

        // هيكلة البيانات ليتم عرضها في العرض (View) بالترتيب: [السنة] <- [المادة] <- [الدرجات]
        $archiveData = [];
        $subjectsByYear = [];

        foreach ($archives as $grade) {
            $year = $grade->academic_year;
            $subjectId = $grade->subject_id;
            
            if (!isset($archiveData[$year])) {
                $archiveData[$year] = [];
                $subjectsByYear[$year] = [];
            }

            if (!isset($archiveData[$year][$subjectId])) {
                $archiveData[$year][$subjectId] = [
                    'subject' => $grade->subject,
                    'sem1_m1' => '-', 'sem1_m2' => '-', 'sem1_m3' => '-', 'sem1_monthly' => 0, 'sem1_final' => '-',
                    'sem2_m1' => '-', 'sem2_m2' => '-', 'sem2_m3' => '-', 'sem2_monthly' => 0, 'sem2_final' => '-',
                    'sem3_m1' => '-', 'sem3_m2' => '-', 'sem3_m3' => '-', 'sem3_monthly' => 0, 'sem3_final' => '-',
                    'year_total' => 0
                ];
                $subjectsByYear[$year][$subjectId] = $grade->subject;
            }

            $term = $grade->semester;
            $type = $grade->exam_type; // monthly_1, monthly_2, monthly_3, mid_term, final
            
            // وضع كل درجة في مكانها المناسب بالمصفوفة حسب الفصل ونوع الاختبار
            if ($term == 1) {
                if ($type == 'monthly_1') $archiveData[$year][$subjectId]['sem1_m1'] = $grade->grade;
                if ($type == 'monthly_2') $archiveData[$year][$subjectId]['sem1_m2'] = $grade->grade;
                if ($type == 'monthly_3') $archiveData[$year][$subjectId]['sem1_m3'] = $grade->grade;
                if ($type == 'final') $archiveData[$year][$subjectId]['sem1_final'] = $grade->grade;
            } elseif ($term == 2) {
                if ($type == 'monthly_1') $archiveData[$year][$subjectId]['sem2_m1'] = $grade->grade;
                if ($type == 'monthly_2') $archiveData[$year][$subjectId]['sem2_m2'] = $grade->grade;
                if ($type == 'monthly_3') $archiveData[$year][$subjectId]['sem2_m3'] = $grade->grade;
                if ($type == 'final') $archiveData[$year][$subjectId]['sem2_final'] = $grade->grade;
            } elseif ($term == 3) {
                if ($type == 'monthly_1') $archiveData[$year][$subjectId]['sem3_m1'] = $grade->grade;
                if ($type == 'monthly_2') $archiveData[$year][$subjectId]['sem3_m2'] = $grade->grade;
                if ($type == 'monthly_3') $archiveData[$year][$subjectId]['sem3_m3'] = $grade->grade;
                if ($type == 'final') $archiveData[$year][$subjectId]['sem3_final'] = $grade->grade;
            }
        }

        // حساب المجاميع الكلية والمتوسطات لكل سنة دراسية
        $yearSummaries = [];
        
        foreach ($archiveData as $year => &$subjects) {
            $grandTotal = 0;
            $maxPossible = 0;

            foreach ($subjects as $subjectId => &$data) {
                // حساب متوسط الشهور للفصل الأول (المجموع / 6، الحد الأقصى 20)
                $m1_1 = $data['sem1_m1'] !== '-' ? (float)$data['sem1_m1'] : 0;
                $m1_2 = $data['sem1_m2'] !== '-' ? (float)$data['sem1_m2'] : 0;
                $m1_3 = $data['sem1_m3'] !== '-' ? (float)$data['sem1_m3'] : 0;
                $count1 = ($data['sem1_m1'] !== '-' ? 1 : 0) + ($data['sem1_m2'] !== '-' ? 1 : 0) + ($data['sem1_m3'] !== '-' ? 1 : 0);
                $data['sem1_monthly'] = $count1 > 0 ? min(($m1_1 + $m1_2 + $m1_3) / 6, 20) : 0;

                // حساب المتوسط الشهري للفصل الثاني (المجموع / 6، بحد أقصى 20)
                $m2_1 = $data['sem2_m1'] !== '-' ? (float)$data['sem2_m1'] : 0;
                $m2_2 = $data['sem2_m2'] !== '-' ? (float)$data['sem2_m2'] : 0;
                $m2_3 = $data['sem2_m3'] !== '-' ? (float)$data['sem2_m3'] : 0;
                $count2 = ($data['sem2_m1'] !== '-' ? 1 : 0) + ($data['sem2_m2'] !== '-' ? 1 : 0) + ($data['sem2_m3'] !== '-' ? 1 : 0);
                $data['sem2_monthly'] = $count2 > 0 ? min(($m2_1 + $m2_2 + $m2_3) / 6, 20) : 0;

                // مجاميع الفصل الدراسي (بحد أقصى 50 لكل فصل)
                $sem1Final = $data['sem1_final'] !== '-' ? (float)$data['sem1_final'] : 0;
                $sem2Final = $data['sem2_final'] !== '-' ? (float)$data['sem2_final'] : 0;
                $t1Total = min($data['sem1_monthly'] + $sem1Final, 50);
                $t2Total = min($data['sem2_monthly'] + $sem2Final, 50);
                
                // المجموع السنوي (بحد أقصى 100)
                $data['year_total'] = min($t1Total + $t2Total, 100);

                // إضافة إلى المجموع الكلي
                $grandTotal += $data['year_total'];
                $maxPossible += 100; // Assuming 100 per subject for the year
            }

            $percentage = $maxPossible > 0 ? ($grandTotal / $maxPossible) * 100 : 0;
            $percentage = round($percentage, 1);
            
            // تعيين التقدير بناءً على المقياس القياسي
            $rating = \App\Models\Grade::getRating($percentage);
            
            $yearSummaries[$year] = [
                'grandTotal' => $grandTotal,
                'maxPossible' => $maxPossible,
                'percentage' => $percentage,
                'rating' => $rating
            ];
        }

        return view('admin.grade_archives.show', compact('student', 'archiveData', 'yearSummaries', 'promotions'));
    }
}
