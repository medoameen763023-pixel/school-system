<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - تحديث بيانات الطالب
 * يفحص التعديلات المدخلة لبيانات الطالب وولي أمره،
 * مستثنياً الطالب الحالي من قواعد تكرار البريد أو الرقم الأكاديمي.
 */
class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'first_name_ar' => 'required|string|max:255',
            'last_name_ar'  => 'required|string|max:255',
            'first_name_en' => 'required|string|max:255',
            'last_name_en'  => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $student->user_id,
            'class_id'      => 'required|exists:classes,id',
            'section_id'    => 'required|exists:sections,id',
            'gender'        => 'required|in:male,female',
            'date_of_birth' => 'required|date|before:today',
            'student_id'    => 'required|unique:students,student_id,' . $student->id,
            'parent_name'   => 'required|string|max:100',
            'parent_phone'  => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
            'password'      => 'nullable|string|min:6',
        ];
    }
}
