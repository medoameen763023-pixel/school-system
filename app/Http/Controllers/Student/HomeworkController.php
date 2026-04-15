<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Homework;

/**
 * متحكم وظائف وواجبات الطلاب - HomeworkController (لوحة الطالب)
 * 
 * يتيح للطالب استعراض قائمة الواجبات المنزلية المضافة من قبل معلميه 
 * والمخصصة لشعبته تحديداً لمعرفة المطلوب منه وتطبيقه.
 */
class HomeworkController extends Controller
{
    /**
     * استعراض قائمة الواجبات المترتبة على الطالب ضمن شعبته مرتبة زمنياً.
     */
    public function index()
    {
        $student = auth()->user()->student;
        // جلب وظائف الشعبة الخاصة بهذا الطالب فقط مع بيانات المعلم والمادة
        $homework = Homework::with(['subject', 'teacher'])
            ->where('section_id', $student->section_id ?? 0)
            ->orderBy('due_date', 'desc')
            ->paginate(20);

        return view('student.homework.index', compact('homework'));
    }
}
