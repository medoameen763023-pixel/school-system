<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuizRequest;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\Subject;

/**
 * متحكم الاختبارات القصيرة - QuizController (لوحة المعلم)
 * 
 * يتيح للمعلم إنشاء وإدارة الاختبارات القصيرة (Quizzes) للطلاب في 
 * الصفوف والمواد التي يدرسها. 
 */
class QuizController extends Controller
{
    /**
     * عرض قائمة الاختبارات القصيرة التي أنشأها المعلم الحالي.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $quizzes = Quiz::with(['subject', 'schoolClass'])
            ->where('teacher_id', $teacher->id ?? 0)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('teacher.quizzes.index', compact('quizzes'));
    }

    /**
     * شاشة إنشاء اختبار قصير جديد لشعبة ومادة محددتين.
     */
    public function create()
    {
        $classes = SchoolClass::with('sections')->get();
        $subjects = Subject::all();
        return view('teacher.quizzes.create', compact('classes', 'subjects'));
    }

    /**
     * حفظ وتوثيق بيانات الاختبار القصير وإضافته للنظام.
     */
    public function store(StoreQuizRequest $request)
    {
        Quiz::create(array_merge($request->validated(), [
            'teacher_id' => auth()->user()->teacher->id,
        ]));

        return redirect()->route('teacher.quizzes.index')->with('success', __('Created successfully'));
    }

    /**
     * حذف اختبار قصير من النظام.
     */
    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
