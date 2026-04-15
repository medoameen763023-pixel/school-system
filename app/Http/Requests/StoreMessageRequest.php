<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إرسال رسالة جديدة
 * يتحقق من المُدخلات الخاصة بنظام المراسلة الداخلية، كالتأكد من
 * وجود المستلم المناسب وإدخال عنوان ومحتوى للرسالة.
 */
class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ];
    }
}
