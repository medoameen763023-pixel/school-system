<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - استعارة كتاب
 * يتحقق من صحة البيانات المرسلة عند عملية إعارة كتاب لطالب،
 * ويتأكد من توفر الكتاب وتحديد تاريخ الإرجاع بشكل صحيح.
 */
class BorrowBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth()->user()?->role, ['admin', 'teacher']);
    }

    public function rules(): array
    {
        return [
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'due_date' => 'required|date|after:today',
        ];
    }
}
