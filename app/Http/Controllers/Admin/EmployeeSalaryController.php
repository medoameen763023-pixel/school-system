<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;

use App\Models\Employee;

/**
 * متحكم إدارة الرواتب الأساسية - EmployeeSalaryController
 * 
 * يتيح للإدارة استعراض وتحديث الرواتب الأساسية الثابتة 
 * لجميع أفراد الطاقم (المعلمين والموظفين الإداريين) في شاشة واحدة.
 */
class EmployeeSalaryController extends Controller
{
    /**
     * عرض قائمة مشتركة تضم المعلمين والموظفين الإداريين لضبط رواتبهم.
     */
    public function index()
    {
        $teachers = Teacher::where('status', 'active')->get()->map(function ($item) {
            $item->staff_type = 'teacher';
            $item->staff_type_label = __('معلم');
            return $item;
        });

        $employees = Employee::where('status', 'active')->get()->map(function ($item) {
            $item->staff_type = 'employee';
            $item->staff_type_label = __('موظف إداري');
            return $item;
        });

        $staff = $teachers->concat($employees)->sortBy('id');

        return view('admin.hr.salaries.index', compact('staff'));
    }

    /**
     * عرض شاشة تعديل الراتب الأساسي لموظف أو معلم.
     */
    public function edit($type, $id)
    {
        if ($type === 'teacher') {
            $employee = Teacher::findOrFail($id);
            $employee->staff_type_label = __('معلم');
        } else {
            $employee = Employee::findOrFail($id);
            $employee->staff_type_label = __('موظف إداري');
        }
        $employee->staff_type = $type;

        return view('admin.hr.salaries.edit', compact('employee'));
    }

    /**
     * تحديث الراتب الأساسي الثابت وحفظه في قاعدة البيانات.
     */
    public function update(Request $request, $type, $id)
    {
        $validated = $request->validate([
            'salary' => 'required|numeric|min:0',
        ]);

        if ($type === 'teacher') {
            $employee = Teacher::findOrFail($id);
        } else {
            $employee = Employee::findOrFail($id);
        }

        $employee->update(['salary' => $validated['salary']]);

        return redirect()->route('admin.hr.salaries.index')->with('success', __('تم تحديث الراتب بنجاح'));
    }
}
