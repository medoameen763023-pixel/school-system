<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Timetable;

/**
 * متحكم الجدول الدراسي - TimetableController (لوحة الطالب)
 * 
 * يعرض للطالب جدول حصصه الدراسية الأسبوعي مجمعاً حسب أيام الأسبوع،
 * متضمناً اسم المادة واسم المعلم لكل حصة وفقاً لشعبته.
 */
class TimetableController extends Controller
{
    /** مصفوفة مساعدة لأسماء أيام الأسبوع باللغة الإنجليزية لضبط الترتيب */
    private const DAY_KEYS = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

    /**
     * جلب وترتيب وعرض الجدول الدراسي الأسبوعي الخاص بشعبة الطالب.
     */
    public function index()
    {
        $student = auth()->user()->student;
        $timetableData = Timetable::with(['subject', 'teacher'])
            ->where('section_id', $student->section_id ?? 0)
            ->orderBy('day_of_week')
            ->orderBy('period_number')
            ->get();
            
        $timetable = [];
        foreach($timetableData as $entry) {
            $timetable[$entry->day_of_week][$entry->period_number] = $entry;
        }

        return view('student.timetable.index', compact('timetable'));
    }
}
