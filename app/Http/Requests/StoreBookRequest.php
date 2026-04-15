<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة كتاب جديد للمكتبة
 * يتحقق من صحة المدخلات عند إضافة كتاب جديد، مثل اسم الكتاب،
 * المؤلف، رقم الـ ISBN، والتأكد من صحة مسار ونوع ملف الكتاب المرفق.
 */
class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'category' => 'required|in:book,reference,guide',
            'subject_id' => 'nullable|exists:subjects,id',
            'total_copies' => 'nullable|integer|min:1',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
