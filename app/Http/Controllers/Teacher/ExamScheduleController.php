<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

/**
 * متحكم استعراض جداول الامتحانات - ExamScheduleController (لوحة المعلم)
 * 
 * يتيح للمعلم استعراض مواعيد الامتحانات (النهائية، الشهرية، إلخ) المقررة
 * للصفوف والشعب التي يقوم بتدريسها فقط، لتسهيل متابعة مواعيد التقييم.
 */
class ExamScheduleController extends Controller
{
    /**
     * عرض جدول الامتحانات للصفوف المخصصة للمعلم الحالي.
     */
    public function index(Request $request)
    {
        $teacher = auth()->user()->teacher;

        $teacher = auth()->user()->teacher;

        // استخراج أرقام الصفوف التي يقوم المعلم بتدريسها لمطابقة مواعيد امتحاناتها
        $teacherClasses = \DB::table('teacher_subjects')
            ->where('teacher_id', $teacher->id)
            ->pluck('class_id')
            ->toArray();

        $query = ExamSchedule::with(['subject', 'schoolClass', 'section'])
            ->whereIn('class_id', $teacherClasses);
        
        // تطبيق فلاتر البحث والفرز (إن وجدت)
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('exam_type')) {
            $query->where('exam_type', $request->exam_type);
        }

        $exams = $query->orderBy('exam_date', 'desc')->paginate(20);
        
        $classes = SchoolClass::whereIn('id', $teacherClasses)->get();

        return view('teacher.exams.index', compact('exams', 'classes'));
    }
}
