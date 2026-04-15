<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة مسار باص/نقل جديد
 * يقوم بفحص اسم المسار وتكلفته وتفاصيله (Description)،
 * للتأكد من أن التكلفة موجبة وأن اسم المسار قد تم إدخاله المطلوبة.
 */
class StoreTransportRouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'cost'        => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Route name is required'),
            'cost.required' => __('Route cost is required'),
            'cost.min'      => __('Cost cannot be negative'),
        ];
    }
}
