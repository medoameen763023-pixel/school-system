<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

/**
 * متحكم وظائف وواجبات الطلاب - HomeworkController (لوحة المعلم)
 * 
 * يتيح للمعلم إضافة وظائف (واجبات منزلية) جديدة للطلاب في الصفوف التي يدرسها،
 * ومتابعة أو حذف الواجبات المضافة سابقاً.
 */
class HomeworkController extends Controller
{
    /**
     * استعراض قائمة الواجبات المرفوعة مسبقاً من قِبل هذا المعلم.
     */
    public function index()
    {
        $homework = Homework::with(['subject', 'schoolClass', 'section'])
            ->where('teacher_id', auth()->user()->teacher->id ?? 0)
            ->orderBy('due_date', 'desc')
            ->paginate(20);
        return view('teacher.homework.index', compact('homework'));
    }

    /**
     * فتح شاشة تعيين واجب دراسي جديد لشعبة ومادة محددتين.
     */
    public function create()
    {
        $teacher = auth()->user()->teacher;
        if ($teacher) {
            $assignedClassIds = $teacher->subjects()->pluck('teacher_subjects.class_id')->unique();
            $assignedSubjectIds = $teacher->subjects()->pluck('subjects.id')->unique();
            $classes = SchoolClass::whereIn('id', $assignedClassIds)->with('sections')->get();
            $subjects = Subject::whereIn('id', $assignedSubjectIds)->get();
        } else {
            $classes = collect();
            $subjects = collect();
        }
        return view('teacher.homework.create', compact('classes', 'subjects'));
    }

    /**
     * حفظ وتوثيق الواجب المخصص، ليظهر لاحقاً للطلاب و إدارته من قِبل النظام.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'due_date' => 'required|date',
        ]);

        Homework::create(array_merge($request->all(), [
            'teacher_id' => auth()->user()->teacher->id,
        ]));

        return redirect()->route('teacher.homework.index')->with('success', __('Created successfully'));
    }

    /**
     * مسح وحذف واجب دراسي من النظام.
     */
    public function destroy(Homework $homework)
    {
        $homework->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
