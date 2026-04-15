<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - تحديث بيانات المعلم
 * يضمن صحة المعلومات المحدثة كالهاتف والتخصص،
 * ويتحقق من استمرارية تفرد البريد الإلكتروني والمواد الدراسية المسندة.
 */
class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $teacher = $this->route('teacher');

        return [
            'first_name_ar'  => 'required|string|max:255',
            'last_name_ar'   => 'required|string|max:255',
            'first_name_en'  => 'required|string|max:255',
            'last_name_en'   => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . $teacher->user_id,
            'phone'          => 'required|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'password'       => 'nullable|string|min:6',
            'subjects'       => 'nullable|array',
            'subjects.*'     => 'exists:subjects,id',
        ];
    }
}
