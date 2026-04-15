<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Grade;
use App\Models\GradeArchive;
use App\Models\StudentPromotion;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * متحكم إدارة الترحيل والترقية الطلابية - PromotionController
 * 
 * يختص بنقل (ترحيل) الطلاب من صف/مستوى دراسي لآخر في نهاية العام الأكاديمي،
 * أو استبقائهم (إعادة السنة) لمن لم يستوفي شروط النجاح بناءً على درجاته.
 * يتيح أرشفة درجات العام المنقضي في سجلات الأرشيف (GradeArchive) لحفظ السجل التاريخي.
 */
class PromotionController extends Controller
{
    /**
     * عرض شاشة الترقية واستعراض سجلات الترقيات الأخيرة.
     */
    public function index()
    {
        $classes = SchoolClass::with('sections')->orderBy('level')->get();
        $settings = Setting::getAllCached();
        $academic_year = $settings['academic_year']['ar'] ?? date('Y');

        // جلب سجلات الترقيات السابقة للعرض
        $recentPromotions = StudentPromotion::with(['student', 'fromClass', 'toClass'])
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.promotions.index', compact('classes', 'academic_year', 'recentPromotions'));
    }

    /**
     * نقطة نهاية (AJAX) - جلب قائمة طلاب صف دراسي (أو شعبة) مع حساب حالاتهم الدراسية 
     * (ناجح/راسب)، ونسبتهم المئوية لتسهيل اختيار من يستحق الترقية.
     */
    public function getStudents(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'nullable|exists:sections,id',
        ]);

        $settings = Setting::getAllCached();
        $academic_year = $settings['academic_year']['ar'] ?? date('Y');

        $query = Student::where('class_id', $request->class_id);
        if ($request->section_id) {
            $query->where('section_id', $request->section_id);
        }
        $students = $query->get();

        $result = [];
        foreach ($students as $student) {
            $hasPassed = Grade::hasPassed($student->id, $academic_year);

            // التحقق من أن الطالب لم تتم ترقيته مسبقاً هذا العام
            $alreadyPromoted = StudentPromotion::where('student_id', $student->id)
                ->where('academic_year', $academic_year)
                ->exists();

            // حساب النسبة المئوية الكلية للطالب
            $subjects = Grade::where('student_id', $student->id)
                ->where('academic_year', $academic_year)
                ->distinct('subject_id')
                ->pluck('subject_id');

            $totalScore = 0;
            $totalMax = 0;
            foreach ($subjects as $subjectId) {
                $totalScore += Grade::calculateYearTotal($student->id, $subjectId, $academic_year);
                $totalMax += Grade::MAX_TOTAL;
            }
            $percentage = $totalMax > 0 ? round(($totalScore / $totalMax) * 100, 1) : 0;
            $rating = Grade::getRating($percentage);

            $result[] = [
                'id' => $student->id,
                'name_ar' => $student->full_name_ar,
                'name_en' => $student->full_name_en,
                'student_id' => $student->student_id,
                'section' => $student->section->name ?? '-',
                'passed' => $hasPassed,
                'percentage' => $percentage,
                'rating' => $rating,
                'total_score' => round($totalScore, 1),
                'total_max' => $totalMax,
                'already_promoted' => $alreadyPromoted,
            ];
        }

        return response()->json($result);
    }

    /**
     * تنفيذ ترقية الطلاب المحددين (ترحيل الدفعة الجماعي).
     * يعتمد Transaction لحفظ بيانات الترقية وأرشفة العلامات بشكل ذري.
     */
    public function promote(Request $request)
    {
        $request->validate([
            'from_class_id' => 'required|exists:classes,id',
            'to_class_id' => 'required|exists:classes,id',
            'to_section_id' => 'nullable|exists:sections,id',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id',
            'force' => 'nullable|boolean',
        ]);

        $settings = Setting::getAllCached();
        $academic_year = $settings['academic_year']['ar'] ?? date('Y');
        $fromClassId = $request->from_class_id;
        $toClassId = $request->to_class_id;
        $toSectionId = $request->to_section_id;
        $force = $request->boolean('force');

        $promoted = 0;
        $retained = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($request->student_ids as $studentId) {
                $student = Student::findOrFail($studentId);

                // التحقق من الترقية المسبقة لمنع الازدواجية
                $alreadyPromoted = StudentPromotion::where('student_id', $studentId)
                    ->where('academic_year', $academic_year)
                    ->exists();

                if ($alreadyPromoted) {
                    $errors[] = $student->full_name_ar . ' - ' . __('تم ترقيته مسبقاً');
                    continue;
                }

                // التحقق من حالة النجاح، مسموح بتخطي شرط النجاح في حال التفعيل اليدوي الـ Force
                $hasPassed = Grade::hasPassed($studentId, $academic_year);

                if (!$hasPassed && !$force) {
                    // استبقاء الطالب (لم يحقق النجاح ولم يتم ترقيته يدوياً)
                    StudentPromotion::create([
                        'student_id' => $studentId,
                        'from_class_id' => $fromClassId,
                        'to_class_id' => $fromClassId, // نفس الصف
                        'from_section_id' => $student->section_id,
                        'to_section_id' => $student->section_id,
                        'academic_year' => $academic_year,
                        'status' => 'retained',
                        'promoted_by' => Auth::id(),
                        'notes' => __('لم يحقق شرط النجاح'),
                    ]);
                    $retained++;
                    continue;
                }

                // أرشفة درجات الطالب وتفريغها للعام الجديد
                $currentGrades = Grade::where('student_id', $studentId)
                    ->where('academic_year', $academic_year)
                    ->get();

                foreach ($currentGrades as $grade) {
                    GradeArchive::create([
                        'student_id' => $grade->student_id,
                        'subject_id' => $grade->subject_id,
                        'exam_type' => $grade->exam_type,
                        'grade' => $grade->grade,
                        'max_grade' => $grade->max_grade,
                        'semester' => $grade->semester,
                        'academic_year' => $grade->academic_year,
                        'notes' => $grade->notes,
                        'recorded_by' => $grade->recorded_by,
                        'archived_at' => now(),
                    ]);
                }

                // إنشاء قيد سجل الترقية
                StudentPromotion::create([
                    'student_id' => $studentId,
                    'from_class_id' => $fromClassId,
                    'to_class_id' => $toClassId,
                    'from_section_id' => $student->section_id,
                    'to_section_id' => $toSectionId,
                    'academic_year' => $academic_year,
                    'status' => 'promoted',
                    'promoted_by' => Auth::id(),
                ]);

                // تحديث بيانات الطالب الحالية بالصف الجديد والشعبة
                $student->update([
                    'class_id' => $toClassId,
                    'section_id' => $toSectionId ?? $student->section_id,
                ]);

                // مسح علامات العام الحالي بعد أرشفتها بنجاح
                Grade::where('student_id', $studentId)
                    ->where('academic_year', $academic_year)
                    ->delete();

                $promoted++;
            }

            DB::commit();

            $message = __('تم ترقية') . " {$promoted} " . __('طالب');
            if ($retained > 0) {
                $message .= ' | ' . __('تم استبقاء') . " {$retained} " . __('طالب');
            }
            if (!empty($errors)) {
                $message .= ' | ' . __('أخطاء') . ': ' . implode(', ', $errors);
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('حدث خطأ أثناء الترقية') . ': ' . $e->getMessage());
        }
    }
}
