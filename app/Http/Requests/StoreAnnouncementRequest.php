<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة إعلان جديد
 * يتحقق من المدخلات عند قيام الإدارة بإنشاء إعلان أو تعميم جديد،
 * ويضمن إدخال التواريخ والنصوص باللغتين العربية والإنجليزية، وتحديد الجمهور المستهدف.
 */
class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title_ar'        => 'required|string|max:255',
            'title_en'        => 'required|string|max:255',
            'content_ar'      => 'required|string',
            'content_en'      => 'required|string',
            'target_audience' => 'required|in:all,teachers,students,class',
            'class_id'        => 'nullable|required_if:target_audience,class|exists:classes,id',
            'priority'        => 'required|in:normal,urgent',
            'start_date'      => 'required|date',
            'end_date'        => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => __('End date must be on or after start date.'),
            'class_id.required_if'    => __('Please select a class when targeting a specific class.'),
        ];
    }
}
