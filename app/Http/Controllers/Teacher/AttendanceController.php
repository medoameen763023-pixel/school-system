<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * متحكم حضور الطلاب - AttendanceController (لوحة المعلم)
 * 
 * يتيح للمعلم أخذ الغياب وتوثيق حضور الطلاب في الشعب التي يدرسها
 * ليوم محدد، وحفظ هذه التوثيقات في النظام للإدارة وأولياء الأمور.
 */
class AttendanceController extends Controller
{
    /**
     * عرض شاشة أخذ الغياب، تظهر فقط الصفوف والشعب المخصصة للمعلم الحالي.
     */
    public function index(Request $request)
    {
        $teacher = auth()->user()->teacher;
        // جلب الشُعب الموكلة لهذا المعلم بصفته "مربي الفصل" فقط
        if ($teacher) {
            $sections = Section::where('class_teacher_id', $teacher->id)->with('schoolClass')->get();
        } else {
            $sections = collect();
        }
        $students = collect();
        $attendance = [];
        $date = $request->get('date', date('Y-m-d'));
        $section_id = $request->get('section_id');

        if ($section_id) {
            $section = Section::findOrFail($section_id);
            // التأكد من أن المعلم الحالي هو مربي هذا الفصل
            if ($section->class_teacher_id !== $teacher->id) {
                abort(403, 'غير مصرح لك بأخذ الحضور لهذه الشعبة. هذه الصلاحية محصورة بمربي الفصل فقط.');
            }

            // جلب الطلاب النشطين في الشعبة المحددة مع سجل غيابهم لذات اليوم (إن وجد)
            $students = Student::where('section_id', $section_id)->where('status', 'active')->get();
            $attendance = Attendance::where('attendable_type', Student::class)
                ->where('date', $date)
                ->where('section_id', $section_id)
                ->pluck('status', 'attendable_id')
                ->toArray();
        }

        return view('teacher.attendance.index', compact('sections', 'students', 'attendance', 'date', 'section_id'));
    }

    /**
     * حفظ سجل الحضور والغياب للطلاب لليوم والشعبة المحددين بالطلب.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'section_id' => 'required|exists:sections,id',
            'attendance' => 'required|array',
        ]);

        $section = Section::findOrFail($request->section_id);
        $teacher = auth()->user()->teacher;

        // التأكد من أن المعلم الحالي هو مربي هذا الفصل قبل الحفظ
        if (!$teacher || $section->class_teacher_id !== $teacher->id) {
             abort(403, 'غير مصرح لك بحفظ الحضور لهذه الشعبة. الصلاحية محصورة بمربي الفصل فقط.');
        }

        $classId = $section->class_id;
        $recordedBy = auth()->id();

        foreach ($request->attendance as $studentId => $status) {
            // استخدام updateOrCreate لتحديث السجل إن كان موجوداً لذات الطالب واليوم، أو إنشائه إن لم يكن
            Attendance::updateOrCreate(
                [
                    'attendable_type' => Student::class,
                    'attendable_id'   => $studentId,
                    'date'            => $request->date
                ],
                [
                    'class_id' => $classId,
                    'section_id' => $request->section_id,
                    'status' => $status,
                    'recorded_by' => $recordedBy,
                ]
            );
        }

        return back()->with('success', __('Saved successfully'));
    }
}
