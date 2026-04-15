<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Student;

/**
 * متحكم الاختبارات القصيرة للأبناء - QuizController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر الاطلاع على الاختبارات القصيرة المجدولة أو المنجزة
 * الخاصة بكل ابن لمعرفة التقييمات السريعة والمستمرة.
 */
class QuizController extends Controller
{
    /**
     * عرض قائمة الاختبارات القصيرة المعينة لصفوف كل ابن.
     */
    public function index()
    {
        $user = auth()->user();
        $parent = $user;
        $students = $parent ? $parent->children : collect();
        $quizData = [];

        foreach ($students as $student) {
            // استخراج وتجميع تفاصيل آخر الاختبارات القصيرة الخاصة بصف الطالب
            $quizData[$student->full_name_ar] = Quiz::with('subject')
                ->where('class_id', $student->class_id)
                ->orderBy('created_at', 'desc')
                ->take(20)
                ->get();
        }

        return view('parent.quizzes.index', compact('quizData', 'students'));
    }
}
