<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - رفع الخطة الأسبوعية
 * يتحقق من مدخلات المعلمين عند رفع خطة أسبوعية لصف معين،
 * لضمان احتواء الخطة على التواريخ الصحيحة والأهداف والتفاصيل.
 */
class StoreWeeklyPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'teacher';
    }

    public function rules(): array
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'week_start' => 'required|date',
            'week_end' => 'required|date|after:week_start',
            'objectives' => 'nullable|string',
            'plan_details' => 'required|string',
        ];
    }
}
