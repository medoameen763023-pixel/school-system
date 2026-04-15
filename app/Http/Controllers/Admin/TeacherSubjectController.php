<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * متحكم توزيع المواد على المعلمين - TeacherSubjectController
 * 
 * يختص بربط المعلمين بالمواد المحددة التي يدرسونها لصفوف وشُعب معينة.
 * هذا الارتباط يفيد لاحقاً في إنشاء الجداول الدراسية وإعطاء صلاحيات الرصد.
 */
class TeacherSubjectController extends Controller
{
    /**
     * عرض قائمة توزيعات المواد على المعلمين، مع إمكانية الفرز حسب المعلم أو الصف.
     */
    public function index(Request $request)
    {
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $classes = SchoolClass::with('sections')->get();

        $page = $request->input('page', 1);
        $perPage = 10; // 10 teachers per page

        // أولاً: جلب المعلمين المرتبطين وتطبيق الفلترة عليهم
        $baseQuery = DB::table('teacher_subjects');
        if ($request->filled('teacher_id')) {
            $baseQuery->where('teacher_id', $request->teacher_id);
        }
        if ($request->filled('class_id')) {
            $baseQuery->where('class_id', $request->class_id);
        }

        $totalTeachers = (clone $baseQuery)->distinct()->count('teacher_id');
        $teacherIds = (clone $baseQuery)->select('teacher_id')->distinct()
                        ->skip(($page - 1) * $perPage)->take($perPage)->pluck('teacher_id');

        // ثانياً: جلب التعيينات للمعلمين الموجودين في هذه الصفحة
        $query = DB::table('teacher_subjects')
            ->join('teachers', 'teacher_subjects.teacher_id', '=', 'teachers.id')
            ->join('subjects', 'teacher_subjects.subject_id', '=', 'subjects.id')
            ->join('classes', 'teacher_subjects.class_id', '=', 'classes.id')
            ->join('sections', 'teacher_subjects.section_id', '=', 'sections.id')
            ->select(
                'teacher_subjects.id',
                'teacher_subjects.teacher_id',
                'teachers.full_name_ar as teacher_name_ar',
                'teachers.full_name_en as teacher_name_en',
                'subjects.name_ar as subject_name_ar',
                'subjects.name_en as subject_name_en',
                'classes.name_ar as class_name_ar',
                'classes.name_en as class_name_en',
                'sections.section_name',
                'teacher_subjects.created_at'
            )
            ->whereIn('teacher_subjects.teacher_id', $teacherIds);

        if ($request->filled('class_id')) {
            $query->where('teacher_subjects.class_id', $request->class_id);
        }

        $allAssignments = $query->orderBy('teachers.full_name_ar', 'asc')
                                ->orderBy('teacher_subjects.created_at', 'desc')
                                ->get();

        // تجميع النتائج للمعلمين
        $grouped = $allAssignments->groupBy(function($item) {
            return $item->{'teacher_name_'.app()->getLocale()} . '|' . $item->teacher_name_en;
        });

        // إنشاء Paginator وهمي للمحافظة على واجهة الـ Blade
        $assignments = new \Illuminate\Pagination\LengthAwarePaginator(
            $grouped, $totalTeachers, $perPage, $page, [
                'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 
                'query' => $request->query()
            ]
        );

        return view('admin.teacher-subjects.index', compact(
            'teachers', 'subjects', 'classes', 'assignments'
        ));
    }

    /**
     * إضافة إسناد جديد لمعلم (ربط المعلم بمادة في صف وشعبة محددة).
     */
    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id'   => 'required|array',
            'class_id.*' => 'exists:classes,id',
            'section_id' => 'required|array',
            'section_id.*' => 'exists:sections,id',
        ]);

        $teacher = Teacher::findOrFail($request->teacher_id);
        $subject = Subject::findOrFail($request->subject_id);

        // التحقق من تخصص المعلم (Smart Validation)
        if (!empty($teacher->specialization)) {
            // تنظيف النصوص للمقارنة (إزالة الـ التعريف، المسافات، التاء المربوطة والهمزات)
            $cleanStr = function($str) {
                return trim(str_replace(['ال', 'ة', 'أ', 'إ', 'آ', ' '], ['', 'ه', 'ا', 'ا', 'ا', ''], mb_strtolower($str)));
            };
            
            $normSpec = $cleanStr($teacher->specialization);
            $normSubjAr = $cleanStr($subject->name_ar);
            $normSubjEn = $cleanStr($subject->name_en);

            if (!str_contains($normSubjAr, $normSpec) && !str_contains($normSpec, $normSubjAr) && 
                !str_contains($normSubjEn, $normSpec) && !str_contains($normSpec, $normSubjEn)) {
                
                $errorMsg = __('لا يمكن إسناد المادة. تخصص المعلم هو (:spec) والمادة المختارة هي (:subj).', [
                    'spec' => $teacher->specialization,
                    'subj' => $subject->{'name_'.app()->getLocale()}
                ]);
                return redirect()->back()->with('error', $errorMsg);
            }
        }

        $now = now();
        $inserts = [];
        $existing = [];

        foreach ($request->section_id as $secId) {
            // الحصول على الـ class_id مباشرة من الشعبة نفسها لضمان الدقة
            $section = \App\Models\Section::find($secId);
            if (!$section) continue;

            $classId = $section->class_id;

            // التحقق من أن هذا الإسناد غير مكرر مسبقاً لمنع التضارب
            $exists = DB::table('teacher_subjects')
                ->where('teacher_id', $request->teacher_id)
                ->where('subject_id', $request->subject_id)
                ->where('class_id', $classId)
                ->where('section_id', $secId)
                ->exists();

            if ($exists) {
                $existing[] = $secId;
            } else {
                $inserts[] = [
                    'teacher_id' => $request->teacher_id,
                    'subject_id' => $request->subject_id,
                    'class_id'   => $classId,
                    'section_id' => $secId,
                    'created_at' => $now,
                ];
            }
        }

        if (count($inserts) > 0) {
            DB::table('teacher_subjects')->insert($inserts);
        }

        if (count($existing) > 0 && count($inserts) == 0) {
            return redirect()->back()->with('error', __('All selected assignments already exist.'));
        } elseif (count($existing) > 0) {
            return redirect()->back()->with('success', __('Some assignments were added, but some already existed and were skipped.'));
        }

        return redirect()->back()->with('success', __('Assignment added successfully.'));
    }

    /**
     * حذف إسناد مادة لمعلم.
     */
    public function destroy($id)
    {
        DB::table('teacher_subjects')->where('id', $id)->delete();
        return redirect()->back()->with('success', __('Assignment deleted successfully.'));
    }
}
