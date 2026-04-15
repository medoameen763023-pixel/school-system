<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Teacher;
use Illuminate\Http\Request;

/**
 * متحكم حضور وانصراف المعلمين - TeacherAttendanceController
 * 
 * يختص بتسجيل ومتابعة حضور وغياب وتأخير المعلمين يومياً.
 */
class TeacherAttendanceController extends Controller
{
    /**
     * عرض شاشة تحضير المعلمين ليوم محدد (الافتراضي: اليوم الحالي).
     */
    public function index(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));
        $teachers = Teacher::where('status', 'active')->get();
        $attendance = Attendance::where('attendable_type', Teacher::class)
            ->where('date', $date)
            ->pluck('status', 'attendable_id')
            ->toArray();

        return view('admin.teacher-attendance.index', compact('teachers', 'attendance', 'date'));
    }

    /**
     * حفظ وتوثيق سجل الحضور والغياب للمعلمين في قاعدة البيانات لليوم المحدد.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
        ]);

        foreach ($request->attendance as $teacherId => $data) {
            Attendance::updateOrCreate(
                [
                    'attendable_type' => Teacher::class,
                    'attendable_id'   => $teacherId,
                    'date'            => $request->date
                ],
                [
                    'status' => $data['status'],
                    'notes' => $data['notes'] ?? null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return back()->with('success', __('Saved successfully'));
    }
}
