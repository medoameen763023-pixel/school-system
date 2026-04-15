<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج قسيمة الراتب - PayrollSlip Model
 * 
 * يمثل قسيمة راتب فردية لمعلم أو موظف ضمن كشف رواتب شهري.
 * تتضمن تفاصيل الراتب: أساسي + بدلات - خصومات - سلف = صافي.
 * يستخدم علاقة Polymorphic ليعمل مع المعلمين والموظفين معاً.
 * 
 * الجدول: payroll_slips
 */
class PayrollSlip extends Model
{
    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'payroll_id',        // معرّف كشف الرواتب الشهري
        'employee_id',       // معرّف المعلم أو الموظف
        'employee_type',     // نوع الكيان: App\Models\Teacher أو App\Models\Employee
        'basic_salary',      // الراتب الأساسي
        'bonuses',           // البدلات والمكافآت
        'deductions',        // الخصومات والجزاءات
        'advances_deducted', // مبلغ السلف المخصوم
        'net_salary',        // صافي الراتب = أساسي + بدلات - خصومات - سلف
        'notes',             // ملاحظات إضافية
    ];

    /** علاقة: القسيمة ← كشف الرواتب (كثير لواحد). */
    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    /**
     * علاقة متعددة الأشكال: تعيد المعلم أو الموظف صاحب القسيمة.
     */
    public function employee()
    {
        return $this->morphTo();
    }
}
