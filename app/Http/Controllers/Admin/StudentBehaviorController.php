<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentBehavior;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

/**
 * متحكم إدارة سلوك الطلاب - StudentBehaviorController
 * 
 * يتيح للإدارة تتبع وتقييم سلوك الطلاب (النقاط الإيجابية والمخالفات السلبية).
 * يمكن استخدامه لطباعة تقارير المخالفات وتكريم الطلاب المتميزين سلوكياً.
 */
class StudentBehaviorController extends Controller
{
    /**
     * عرض قائمة سجلات السلوك لجميع الطلاب مع الفلاتر.
     * يمكن التصفية حسب النوع (إيجابي/سلبي) وحسب الطالب.
     */
    public function index(Request $request)
    {
        $query = StudentBehavior::with(['student', 'teacher']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        $records = $query->orderBy('date', 'desc')->paginate(20);
        $classes = SchoolClass::with('sections')->get();

        return view('admin.behavior.index', compact('records', 'classes'));
    }

    /**
     * عرض نموذج إضافة سجل سلوك جديد (نقطة إيجابية أو ملاحظة سلبية).
     */
    public function create()
    {
        $classes = SchoolClass::with('sections')->get();
        $teachers = Teacher::all();
        return view('admin.behavior.create', compact('classes', 'teachers'));
    }

    /**
     * حفظ السجل السلوكي في قاعدة البيانات.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'type' => 'required|in:positive,negative',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'points' => 'required|integer',
            'date' => 'required|date',
        ]);

        StudentBehavior::create($request->all());

        return redirect()->route('admin.behavior.index')->with('success', __('Created successfully'));
    }

    /**
     * حذف السجل السلوكي.
     */
    public function destroy(StudentBehavior $behavior)
    {
        $behavior->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
