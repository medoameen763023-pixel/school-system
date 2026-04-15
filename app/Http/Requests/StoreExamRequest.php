<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - جدولة امتحان جديد
 * يقوم بالتحقق من المدخلات عند قيام الإدارة بجدولة امتحان (شهري، نصفي، نهائي)،
 * مثل التأكد من المادة، الصف، تواريخ ووقت البدء والانتهاء.
 */
class StoreExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'exam_type' => 'required|in:monthly,midterm,final',
            'exam_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room' => 'nullable|string|max:50',
            'semester' => 'required|in:1,2',
            'academic_year' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ];
    }
}
