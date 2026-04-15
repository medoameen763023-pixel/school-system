<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - رفع التقرير اليومي
 * يستخدم للتحقق من بيانات التقرير اليومي المُرسل من قبل المعلم،
 * للتأكد من ربط التقرير بالصف والمادة وتدوين المواضيع التي تم تدريسها.
 */
class StoreDailyReportRequest extends FormRequest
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
            'report_date' => 'required|date',
            'topics_covered' => 'required|string',
            'homework_assigned' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
