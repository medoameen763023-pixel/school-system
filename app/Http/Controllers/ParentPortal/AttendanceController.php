<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;

/**
 * متحكم سجل الحضور والغياب - AttendanceController (لوحة ولي الأمر)
 * 
 * يتيح لولي الأمر متابعة سجلات الحضور والغياب اليومية لجميع أبنائه،
 * ليكون على إطلاع مباشر بالتزامهم بالدوام المدرسي.
 */
class AttendanceController extends Controller
{
    /**
     * عرض سجل الغياب والحضور بآخر 30 يوم لكل ابن من أبناء ولي الأمر الحالي.
     */
    public function index()
    {
        $user = auth()->user();
        $parent = $user;
        $students = $parent ? $parent->children : collect();
        $attendanceData = [];

        foreach ($students as $student) {
            // تجميع بيانات الحضور لكل طالب على حدة مرتبة حسب التاريخ (أحدث 30 يوماً)
            $attendanceData[$student->full_name_ar] = Attendance::where('attendable_type', Student::class)
                ->where('attendable_id', $student->id)
                ->orderBy('date', 'desc')
                ->take(30)
                ->get();
        }

        return view('parent.attendance.index', compact('attendanceData', 'students'));
    }
}
