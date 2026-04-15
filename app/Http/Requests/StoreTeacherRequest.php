<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة معلم جديد
 * يعالج التحقق من صحة معلومات المعلم الأساسية (كالاسم، الرقم، التخصص والراتب)
 * وكذلك حساب الدخول للنظام وتخصيص المواد التي سيدرسها.
 */
class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'first_name_ar'  => 'required|string|max:255',
            'last_name_ar'   => 'required|string|max:255',
            'first_name_en'  => 'required|string|max:255',
            'last_name_en'   => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'username'       => 'required|string|unique:users,username',
            'password'       => 'required|string|min:6',
            'phone'          => 'required|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'hire_date'      => 'nullable|date',
            'salary'         => 'nullable|numeric|min:0',
            'subjects'       => 'nullable|array',
            'subjects.*'     => 'exists:subjects,id',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'    => __('This email is already registered.'),
            'username.unique' => __('This username is already taken.'),
        ];
    }
}
