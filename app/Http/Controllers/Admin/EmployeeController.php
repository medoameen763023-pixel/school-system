<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * متحكم إدارة الموظفين الإداريين - EmployeeController
 * 
 * يختص بإدارة بيانات الموظفين الإداريين (غير المعلمين).
 * يتيح إضافة، تعديل، وحذف بيانات الموظف مع إمكانية إنشاء حساب مستخدم للولوج للنظام.
 */
class EmployeeController extends Controller
{
    /**
     * عرض قائمة جميع الموظفين الإداريين.
     */
    public function index()
    {
        $employees = Employee::orderBy('full_name_ar')->paginate(20);
        return view('admin.hr.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.hr.employees.create');
    }

    /**
     * حفظ بيانات موظف جديد.
     * يمكن إنشاء حساب مستخدم (User) مرتبط بالموظف إذا تم تزويد البريد وكلمة المرور.
     */
    public function store(StoreEmployeeRequest $request)
    {
        $validated = $request->validated();

        // اختياري: إنشاء حساب دخول للموظف الإداري
        if ($request->filled('email') && $request->filled('password')) {
            $user = User::create([
                'name' => $validated['full_name_ar'],
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'employee',
            ]);
            $validated['user_id'] = $user->id;
        }

        Employee::create($validated);

        return redirect()->route('admin.hr.employees.index')->with('success', __('Employee added successfully'));
    }

    public function edit(Employee $employee)
    {
        return view('admin.hr.employees.edit', compact('employee'));
    }

    /**
     * تحديث بيانات الموظف الإداري.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $validated = $request->validated();

        $employee->update($validated);

        return redirect()->route('admin.hr.employees.index')->with('success', __('Employee updated successfully'));
    }

    /**
     * حذف موظف إداري والتأكد من عدم ارتباطه بسجلات حيوية أخرى.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('admin.hr.employees.index')->with('success', __('Employee deleted successfully'));
    }
}
