<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * طلب نموذج (FormRequest) - إضافة فاتورة رسوم
 * يتحقق من المدخلات عند استصدار فاتورة رسوم دراسية أو غيرها لطالب،
 * مع التأكد من اختيار نوع الرسوم وقيمة المبلغ وتاريخ الفاتورة.
 */
class StoreFeeInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'student_id'   => 'required|exists:students,id',
            'fee_type_id'  => 'required|exists:fee_types,id',
            'amount'       => 'required|numeric|min:1',
            'invoice_date' => 'required|date',
            'description'  => 'nullable|string|max:500',
            'discount_id'  => 'nullable|exists:discounts,id',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required'  => __('Student is required'),
            'fee_type_id.required' => __('Fee type is required'),
            'amount.required'      => __('Amount is required'),
            'amount.min'           => __('Amount must be at least 1'),
            'invoice_date.required'=> __('Invoice date is required'),
        ];
    }
}
