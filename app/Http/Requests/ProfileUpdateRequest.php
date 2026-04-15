<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * طلب نموذج (FormRequest) - تحديث الملف الشخصي
 * يقوم بالتحقق من البيانات المدخلة عند رغبة المستخدم بتعديل بياناته الشخصية كالاسم والبريد،
 * ويتأكد من عدم تكرار البريد الإلكتروني مع استثناء المستخدم الحالي.
 */
class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }
}
