<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - تحديث إعدادات النظام
 * يعالج فحص مدخلات إعدادات المدرسة (كالاسم، السنة الأكاديمية، نوع المدرسة)
 * بالإضافة للتأكد من إعدادات الربط مع بوابات الدفع كـ Stripe.
 */
class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'school_name_ar' => 'required|string|max:255',
            'school_name_en' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
            'current_semester' => 'required|in:1,2',
            'school_type' => 'required|in:private,government',
            
            // Payment Integrations
            'is_stripe_enabled' => 'nullable|boolean',
            'stripe_key' => 'nullable|string',
            'stripe_secret' => 'nullable|string',
        ];
    }
}
