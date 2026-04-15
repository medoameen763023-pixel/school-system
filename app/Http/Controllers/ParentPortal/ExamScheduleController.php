<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\ExamSchedule;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * متحكم جداول الامتحانات - ExamScheduleController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر استعراض مواعيد الامتحانات الخاصة بكل ابن من أبنائه
 * حسب صفهم وشعبتهم الدراسية للاستعداد والمتابعة.
 */
class ExamScheduleController extends Controller
{
    /**
     * عرض قائمة الامتحانات لتبويب الابن المختار.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $parent = $user;

        $children = $parent
            ? $parent->children()->with(['schoolClass', 'section'])->get()
            : collect();

        // الابن المختار حالياً (افتراضياً الأول إن وجد)
        $selectedChildId = (int) $request->input('child_id', $children->first()?->id ?? 0);
        $child = $children->firstWhere('id', $selectedChildId) ?? $children->first();

        $exams = collect();

        if ($child) {
            $classId = $child->class_id;
            $sectionId = $child->section_id;

            // جلب الامتحانات الخاصة بصف الطالب وابنه المختار بالتحديد
            $exams = ExamSchedule::with(['subject'])
                ->where('class_id', $classId)
                ->where(function ($q) use ($sectionId) {
                    $q->whereNull('section_id')
                      ->orWhere('section_id', $sectionId);
                })
                ->orderBy('exam_date', 'asc')
                ->get();
        }

        return view('parent.exams.index', compact('children', 'child', 'selectedChildId', 'exams'));
    }
}
