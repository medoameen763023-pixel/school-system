<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - تسجيل طالب جديد
 * يفحص ويتحقق من بيانات الطالب الأساسية (الاسم، البريد، كلمة المرور)
 * وبيانات ولي الأمر، بالإضافة للتأكد من عدم تكرار الرقم الأكاديمي أو الحساب.
 */
class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'first_name_ar' => 'required|string|max:255',
            'last_name_ar'  => 'required|string|max:255',
            'first_name_en' => 'required|string|max:255',
            'last_name_en'  => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'username'      => 'required|string|unique:users,username',
            'password'      => 'required|string|min:6',
            'class_id'      => 'required|exists:classes,id',
            'section_id'    => 'required|exists:sections,id',
            'gender'        => 'required|in:male,female',
            'date_of_birth' => 'required|date|before:today',
            'student_id'    => 'required|unique:students,student_id',
            'parent_name'   => 'required|string|max:100',
            'parent_phone'  => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name_ar.required' => __('First name (Arabic) is required.'),
            'email.unique'           => __('This email is already registered.'),
            'username.unique'        => __('This username is already taken.'),
            'student_id.unique'      => __('This student ID already exists.'),
            'date_of_birth.before'   => __('Date of birth must be in the past.'),
        ];
    }
}
