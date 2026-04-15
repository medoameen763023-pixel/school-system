<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use Illuminate\Http\Request;

/**
 * متحكم استعراض جداول الامتحانات - ExamScheduleController (لوحة الطالب)
 * 
 * يتيح للطالب استعراض مواعيد الامتحانات (النهائية، الشهرية، إلخ) المقررة
 * لصفه وشعبته بالتحديد.
 */
class ExamScheduleController extends Controller
{
    /**
     * عرض قائمة الامتحانات المجدولة لصف وشعبة الطالب الحالي مرتبة تصاعدياً.
     */
    public function index()
    {
        $student = auth()->user()->student;
        $classId = $student->class_id;
        $sectionId = $student->section_id;

        // جلب الامتحانات المخصصة لصف الطالب ولشعبته تحديداً (أو كل الشعب إن كانت null)
        $exams = ExamSchedule::with(['subject', 'schoolClass'])
            ->where('class_id', $classId)
            ->where(function ($q) use ($sectionId) {
                $q->whereNull('section_id')
                  ->orWhere('section_id', $sectionId);
            })
            ->orderBy('exam_date', 'asc')
            ->get();

        return view('student.exams.index', compact('exams'));
    }
}
