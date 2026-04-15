<?php

namespace App\Http\Requests;

use App\Models\Grade;
use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - حفظ الدرجات
 * يتحقق من صحة الدرجات المدخلة من قِبل المعلم، ويضمن ألا تتجاوز
 * الدرجة المدخلة الدرجة العظمى المخصصة لذلك النوع من الامتحانات (مثال: شهري، نهائي).
 */
class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'teacher']);
    }

    public function rules(): array
    {
        $examType = (string) $this->input('exam_type');
        if (!in_array($examType, Grade::EXAM_TYPES)) {
            $examType = Grade::EXAM_TYPES[0] ?? 'monthly_1';
        }
        $maxGrade = Grade::getMaxForType($examType);

        return [
            'class_id'   => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_type'  => 'required|string|in:' . implode(',', Grade::EXAM_TYPES),
            'semester'   => 'required|in:1,2',
            'grades'     => 'required|array',
            'grades.*'   => 'nullable|numeric|min:0|max:' . $maxGrade,
        ];
    }

    public function messages(): array
    {
        $examType = (string) $this->input('exam_type');
        if (!in_array($examType, Grade::EXAM_TYPES)) {
            $examType = Grade::EXAM_TYPES[0] ?? 'monthly_1';
        }
        $maxGrade = Grade::getMaxForType($examType);

        return [
            'grades.required' => __('Please enter at least one grade.'),
            'grades.*.max'    => __('Grade cannot exceed') . ' ' . $maxGrade,
            'grades.*.min'    => __('Grade cannot be negative.'),
        ];
    }
}
