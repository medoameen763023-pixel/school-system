<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة مادة دراسية
 * للتحقق من بيانات المادة الدراسية كاسم المادة بالعربية والإنجليزية ورمز المادة (Code)،
 * مع التأكد من عدم تكرار رمز المادة في النظام.
 */
class StoreSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $subjectId = $this->route('subject')?->id ?? $this->route('subject');

        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:subjects,code,' . $subjectId,
        ];
    }
}
