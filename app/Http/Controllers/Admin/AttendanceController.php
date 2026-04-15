<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * متحكم تسجيل حضور وغياب الطلاب - AttendanceController
 * 
 * يتيح للإدارة تسجيل الغياب اليومي لطلاب صف وشعبة محددة دفعة واحدة.
 */
class AttendanceController extends Controller
{
    /**
     * عرض شاشة تحضير الطلاب.
     * تعرض الشاشة فلاتر اختيار الصف، الشعبة، والتاريخ.
     * عند اختيار الصف والشعبة يتم جلب وعرض قائمة طلاب هذه الشعبة.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Attendance::class);

        $classes = SchoolClass::all();
        $students = [];
        
        $selected_class = $request->class_id;
        $selected_section = $request->section_id;
        $date = $request->date ?? date('Y-m-d'); // افتراضياً تاريخ اليوم

        // جلب الطلاب في حال تم تحديد الصف والشعبة مع حساب المستخدم لمنع N+1
        if ($selected_class && $selected_section) {
            $students = Student::with(['user'])->where('class_id', $selected_class)
                               ->where('section_id', $selected_section)
                               ->get();
        }

        return view('admin.attendance.index', compact('classes', 'students', 'selected_class', 'selected_section', 'date'));
    }

    /**
     * حفظ سجلات الحضور والغياب للطلاب.
     * 
     * يستقبل مصفوفة تحتوي (معرّف الطالب => الحالة: حاضر/غائب...).
     * يستخدم updateOrCreate للتحديث إذا كان مسجلاً مسبقاً، أو لإنشاء سجل جديد.
     */
    public function store(StoreAttendanceRequest $request)
    {
        $this->authorize('create', Attendance::class);
        $validated = $request->validated();

        // التكرار على كل طالب وتحديث حالته بالتاريخ المحدد
        foreach ($validated['attendance'] as $student_id => $status) {
            Attendance::updateOrCreate(
                [
                    'attendable_type' => Student::class, // نوع الكيان (طالب)
                    'attendable_id'   => $student_id,    // معرّف الطالب
                    'date'            => $validated['date'], // تاريخ التسجيل
                ],
                [
                    'status' => $status, // الحالة (present, absent, late, excused)
                ]
            );
        }

        return redirect()->back()->with('success', __('Attendance saved successfully.'));
    }
}
