<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج كشف الرواتب - Payroll Model
 * 
 * يمثل كشف رواتب شهري لجميع الموظفين والمعلمين.
 * يمر بعدة مراحل: إنشاء → موافقة → تحويل لمدفوع.
 * 
 * الجدول: payrolls
 */
class Payroll extends Model
{
    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'month',        // رقم الشهر (1-12)
        'year',         // السنة (2026)
        'status',       // الحالة: draft (مسودة), approved (معتمد), paid (مدفوع)
        'total_amount', // المبلغ الإجمالي لجميع الرواتب
        'notes',        // ملاحظات
    ];

    /**
     * علاقة: كشف الرواتب ← قسائم الرواتب الفردية (واحد لكثير).
     * كل كشف يحتوي على قسيمة لكل معلم/موظف.
     */
    public function slips()
    {
        return $this->hasMany(PayrollSlip::class);
    }

    /**
     * خاصية محسوبة: اسم الشهر بالعربية.
     * تحوّل رقم الشهر (1) إلى اسمه ("يناير").
     */
    public function getMonthNameAttribute()
    {
        $months = [1=>'يناير',2=>'فبراير',3=>'مارس',4=>'أبريل',5=>'مايو',6=>'يونيو',
                   7=>'يوليو',8=>'أغسطس',9=>'سبتمبر',10=>'أكتوبر',11=>'نوفمبر',12=>'ديسمبر'];
        return $months[$this->month] ?? $this->month;
    }
}
