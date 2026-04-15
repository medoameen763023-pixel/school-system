<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Timetable;

/**
 * متحكم عرض الجدول الدراسي - TimetableController (لوحة المعلم)
 * 
 * يقوم بجلب وعرض الجدول الأسبوعي (الحصص الدراسية) المخصص للمعلم، 
 * موزعة حسب الأيام وأرقام الحصص ليسهل له متابعة أوقات ومواقع عمله.
 */
class TimetableController extends Controller
{
    /** مصفوفة مرجعية لأيام الأسبوع باللغة الإنجليزية للترتيب والمقارنة */
    private const DAY_KEYS = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

    /**
     * جلب وبناء وعرض الجدول الأسبوعي للمعلم.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $timetableData = Timetable::with(['subject', 'schoolClass', 'section'])
            ->where('teacher_id', $teacher->id ?? 0)
            ->orderBy('day_of_week')
            ->orderBy('period_number')
            ->get();
            
        $timetable = [];
        foreach($timetableData as $entry) {
            $timetable[$entry->day_of_week][$entry->period_number] = $entry;
        }

        return view('teacher.timetable.index', compact('timetable'));
    }
}
