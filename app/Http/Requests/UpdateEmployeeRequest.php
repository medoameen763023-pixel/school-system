<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - تعديل بيانات الموظف
 * يتأكد من صحة الحقول عند تعديل بيانات موظف حالي (غير المعلمين)،
 * كالاسم، التخصص، وحالة الموظف (نشط، غير نشط).
 */
class UpdateEmployeeRequest extends FormRequest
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
            'job_title'     => 'required|string|max:100',
            'department'    => 'nullable|string|max:100',
            'phone'         => 'nullable|string|max:20',
            'salary'        => 'required|numeric|min:0',
            'contract_type' => 'required|in:full_time,part_time,temporary',
            'hire_date'     => 'nullable|date',
            'national_id'   => 'nullable|string|max:30',
            'bank_account'  => 'nullable|string|max:50',
            'status'        => 'required|in:active,inactive',
        ];
    }
}
