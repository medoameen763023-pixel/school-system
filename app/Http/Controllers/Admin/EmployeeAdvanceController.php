<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAdvance;
use App\Models\Teacher;
use App\Models\Employee;
use Illuminate\Http\Request;

/**
 * متحكم إدارة السلف المالية - EmployeeAdvanceController
 * 
 * يتعامل مع طلبات السلف (القروض المصغرة) للمعلمين والموظفين.
 * يتيح تسجيل السلفة وتحديد الشهر الذي سيتم خصمها فيه من مسير الرواتب.
 */
class EmployeeAdvanceController extends Controller
{
    /**
     * عرض قائمة السلف المسجلة في النظام.
     */
    public function index()
    {
        $advances = EmployeeAdvance::with('advanceable')->latest()->paginate(20);
        return view('admin.hr.advances.index', compact('advances'));
    }

    /**
     * عرض نموذج تسجيل سلفة مالية جديدة واختيار نوع الموظف (معلم/إداري).
     */
    public function create()
    {
        $teachers = Teacher::where('status', 'active')->get();
        $employees = Employee::where('status', 'active')->get();
        return view('admin.hr.advances.create', compact('teachers', 'employees'));
    }

    /**
     * حفظ السلفة المالية في قاعدة البيانات (حالة مبدئية: قيد الانتظار pending).
     * يربط السلفة بالمستفيد باستخدام العلاقات المتعددة (Polymorphic).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_type'   => 'required|in:teacher,employee',
            'staff_id'     => 'required|integer',
            'amount'       => 'required|numeric|min:1',
            'advance_date' => 'required|date',
            'deduct_month' => 'nullable|string',
            'notes'        => 'nullable|string',
        ]);

        $type = $validated['staff_type'] === 'teacher'
            ? 'App\\Models\\Teacher'
            : 'App\\Models\\Employee';

        EmployeeAdvance::create([
            'advanceable_type' => $type,
            'advanceable_id'   => $validated['staff_id'],
            'amount'           => $validated['amount'],
            'advance_date'     => $validated['advance_date'],
            'deduct_month'     => $validated['deduct_month'],
            'notes'            => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.hr.advances.index')->with('success', __('Advance added successfully'));
    }

    /**
     * الموافقة على السلفة واعتمادها (تصبح قابلة للخصم في مسير الرواتب).
     */
    public function approve(EmployeeAdvance $advance)
    {
        if ($advance->status !== 'pending') {
            return redirect()->back()->with('error', __('Cannot approve a non-pending advance'));
        }

        $advance->update(['status' => 'approved']);
        return redirect()->route('admin.hr.advances.index')->with('success', __('Advance approved successfully'));
    }

    /**
     * حذف السلفة.
     */
    public function destroy(EmployeeAdvance $advance)
    {
        $advance->delete();
        return redirect()->route('admin.hr.advances.index')->with('success', __('Advance deleted'));
    }
}
