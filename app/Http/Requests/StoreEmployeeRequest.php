<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة موظف جديد
 * يتحقق من بيانات الموظف (كالاسم، الرقم الوظيفي، وتفاصيل الراتب والعقد)،
 * مع التضميد للتحقق من عدم تكرار الرقم الوظيفي أو البريد الإلكتروني.
 */
class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'full_name_ar'  => 'required|string|max:100',
            'full_name_en'  => 'nullable|string|max:100',
            'employee_id'   => 'required|string|max:20|unique:employees,employee_id',
            'job_title'     => 'required|string|max:100',
            'department'    => 'nullable|string|max:100',
            'phone'         => 'nullable|string|max:20',
            'salary'        => 'required|numeric|min:0',
            'contract_type' => 'required|in:full_time,part_time,temporary',
            'hire_date'     => 'nullable|date',
            'national_id'   => 'nullable|string|max:30',
            'bank_account'  => 'nullable|string|max:50',
            'email'         => 'nullable|email|unique:users,email',
            'password'      => 'nullable|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'full_name_ar.required' => __('Arabic name is required'),
            'employee_id.required'  => __('Employee ID is required'),
            'employee_id.unique'    => __('Employee ID already exists'),
            'salary.required'       => __('Salary is required'),
            'contract_type.required'=> __('Contract type is required'),
        ];
    }
}
