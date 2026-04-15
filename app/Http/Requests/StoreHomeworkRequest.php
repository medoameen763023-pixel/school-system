<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة واجب منزلي
 * يعالج التحقق من بيانات الواجب المدرسي مثل العنوان، الوصف، المادة،
 * وموعد التسليم المستقبلي والمرفقات لتسهيل تواصل المعلم مع تلاميذه.
 */
class StoreHomeworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'teacher']);
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'class_id'    => 'required|exists:classes,id',
            'section_id'  => 'required|exists:sections,id',
            'subject_id'  => 'required|exists:subjects,id',
            'due_date'    => 'required|date|after_or_equal:today',
            'attachment'  => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'due_date.after_or_equal' => __('Due date must be today or later.'),
            'attachment.max'          => __('Attachment size must not exceed 5MB.'),
        ];
    }
}
