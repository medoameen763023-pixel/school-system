<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة اختبار قصير (كويز)
 * يتحقق من مدخلات المعلم عند إنشاء اختبار قصير جديد،
 * وتتضمن حقول العنوان، المادة، الصف، والوقت المسموح للاختبار.
 */
class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth()->user()?->role, ['admin', 'teacher']);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'time_limit' => 'nullable|integer|min:1',
        ];
    }
}
