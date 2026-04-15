<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - تسجيل الحضور والغياب
 * يتحقق من صحة البيانات عند تسجيل المعلم لحضور الطلاب،
 * ويضمن تقييد التاريخ وعدم إدخال تواريخ مستقبلية ويتحقق من حالات الغياب.
 */
class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'teacher']);
    }

    public function rules(): array
    {
        return [
            'date'         => 'required|date|before_or_equal:today',
            'attendance'   => 'required|array|min:1',
            'attendance.*' => 'in:present,absent,late,excused',
        ];
    }

    public function messages(): array
    {
        return [
            'date.before_or_equal' => __('Cannot record attendance for future dates.'),
            'attendance.required'  => __('Please select attendance status for at least one student.'),
        ];
    }
}
