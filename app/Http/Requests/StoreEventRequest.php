<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة فعالية جديدة للتقويم
 * يتولى فحص مدخلات الفعاليات والأحداث المدرسية والإجازات،
 * ويتأكد من تواريخ البداية والنهاية وأنها منطقية.
 */
class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:holiday,exam,event,meeting',
            'color' => 'nullable|string|max:20',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
        ];
    }
}
