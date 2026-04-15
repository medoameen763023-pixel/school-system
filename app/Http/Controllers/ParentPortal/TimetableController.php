<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\Student;

/**
 * متحكم الجدول الدراسي للأبناء - TimetableController (لوحة ولي الأمر)
 * 
 * يعرض لولي الأمر جداول الحصص الأسبوعية بشكل مجمع ومبوب لكل طالب من أبنائه
 * لمعرفة الحصص والمعلمين لكل يوم دراسي.
 */
class TimetableController extends Controller
{
    /** مصفوفة مرجعية لأيام الأسبوع باللغة الإنجليزية لتنظيم العرض */
    private const DAY_KEYS = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

    /**
     * بناء واستعراض الجداول الدراسية لجميع الأبناء معاً ضمن تبويبات أو أقسام.
     */
    public function index()
    {
        $user = auth()->user();
        $parent = $user;
        $students = $parent ? $parent->children : collect();
        $timetableData = [];

        foreach ($students as $student) {
            // جلب جدول حصص هذا الطالب وتوزيعه بهيكلية مريحة للعرض
            $entries = Timetable::with(['subject', 'teacher'])
                ->where('section_id', $student->section_id)
                ->orderBy('day_of_week')
                ->orderBy('period_number')
                ->get();
                
            $studentTimetable = [];
            foreach($entries as $entry) {
                $studentTimetable[$entry->day_of_week][$entry->period_number] = $entry;
            }
            $timetableData[$student->full_name_ar] = $studentTimetable;
        }

        return view('parent.timetable.index', compact('timetableData', 'students'));
    }
}
