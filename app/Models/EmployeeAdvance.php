<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج السلفة - EmployeeAdvance Model
 * 
 * يمثل سلفة مالية يطلبها معلم أو موظف ويتم خصمها من الراتب لاحقاً.
 * يستخدم علاقة متعددة الأشكال (Polymorphic) ليعمل مع المعلمين والموظفين معاً.
 * 
 * الجدول: employee_advances
 */
class EmployeeAdvance extends Model
{
    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'advanceable_id',   // معرّف المعلم أو الموظف
        'advanceable_type', // نوع الكيان: App\Models\Teacher أو App\Models\Employee
        'amount',           // مبلغ السلفة
        'advance_date',     // تاريخ طلب السلفة
        'deduct_month',     // الشهر الذي سيتم الخصم فيه (مثل: 2026-03)
        'status',           // الحالة: pending (معلقة), approved (مقبولة), rejected (مرفوضة)
        'notes',            // ملاحظات إضافية
    ];

    /**
     * علاقة متعددة الأشكال: تعيد المعلم أو الموظف صاحب السلفة.
     */
    public function advanceable()
    {
        return $this->morphTo();
    }
}
