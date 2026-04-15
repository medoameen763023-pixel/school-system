<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;

/**
 * متحكم الاختبارات القصيرة - QuizController (لوحة الطالب)
 * 
 * يتيح للطالب استعراض تفاصيل الاختبارات القصيرة (Quizzes) المعينة لصفه،
 * للتمكن من رؤيتها أو (إن كانت مفعلة إلكترونياً) الدخول وتأديتها.
 */
class QuizController extends Controller
{
    /**
     * عرض قائمة الاختبارات القصيرة المخصصة لصف الطالب.
     */
    public function index()
    {
        $student = auth()->user()->student;
        $quizzes = Quiz::with('subject')
            ->where('class_id', $student->class_id ?? 0)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('student.quizzes.index', compact('quizzes'));
    }

    /**
     * عرض تفاصيل اختبار قصير محدد للطالب (مثل التعليمات، المدة، الأسئلة).
     */
    public function show(Quiz $quiz)
    {
        return view('student.quizzes.show', compact('quiz'));
    }
}
