<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Models\ExamSchedule;
use App\Models\SchoolClass;
use App\Models\Subject;

/**
 * متحكم إدارة جدول الاختبارات - ExamScheduleController
 * 
 * يتيح للإدارة إنشاء وعرض وجدولة الاختبارات المختلفة (نصفي، نهائي، إلخ)
 * للصفوف والشعب المختلفة.
 */
class ExamScheduleController extends Controller
{
    /**
     * عرض قائمة الاختبارات المجدولة مع إمكانية الفلترة.
     * يدعم الفلترة حسب الصف ونوع الاختبار.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = ExamSchedule::with(['subject', 'schoolClass', 'section']);
        
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('exam_type')) {
            $query->where('exam_type', $request->exam_type);
        }

        $exams = $query->orderBy('exam_date', 'desc')->paginate(20);
        $classes = SchoolClass::all();
        $subjects = Subject::all();

        return view('admin.exams.index', compact('exams', 'classes', 'subjects'));
    }

    /**
     * عرض نموذج إضافة اختبار جديد في الجدول.
     */
    public function create()
    {
        $classes = SchoolClass::with('sections')->get();
        $subjects = Subject::all();
        return view('admin.exams.create', compact('classes', 'subjects'));
    }

    /**
     * حفظ موعد اختبار جديد في قاعدة البيانات.
     * يتم تسجيل هوية المستخدم الذي قام بإنشاء الجدول (المدير).
     */
    public function store(StoreExamRequest $request)
    {
        ExamSchedule::create(array_merge($request->validated(), ['created_by' => auth()->id()]));

        return redirect()->route('admin.exams.index')->with('success', __('Created successfully'));
    }

    /**
     * حذف موعد اختبار من الجدول.
     */
    public function destroy(ExamSchedule $exam)
    {
        $exam->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
