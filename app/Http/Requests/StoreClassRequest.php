<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة صف دراسي جديد
 * يعالج التحقق من صحة بيانات الصفوف، مثل اسم الصف باللغتين،
 * وقسم المرحلة الدراسية (ابتدائي، إعدادي، ثانوي) لتجنب الأخطاء.
 */
class StoreClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $classId = $this->route('class')?->id ?? $this->route('class');

        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'level' => 'required|in:elementary,middle,high',
            'grade_level' => 'required|integer|min:1',
        ];
    }
}
