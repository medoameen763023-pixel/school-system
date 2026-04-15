<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * نموذج فاتورة الرسوم - FeeInvoice Model
 * 
 * يمثل فاتورة رسوم صادرة لطالب بمبلغ محدد.
 * يتم تتبع المبالغ المدفوعة والمتبقية عبر علاقتها بالإيصالات.
 * يتم تسجيل جميع التغييرات تلقائياً في سجل التدقيق.
 * 
 * الجدول: fee_invoices
 */
class FeeInvoice extends Model
{
    use HasFactory, LogsActivity;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'student_id',      // معرّف الطالب المفوتر
        'fee_type_id',     // معرّف نوع الرسوم
        'amount',          // مبلغ الفاتورة الإجمالي
        'invoice_date',    // تاريخ إصدار الفاتورة
        'description',     // وصف / ملاحظات
        'status',          // الحالة: unpaid (غير مدفوعة), partial (مدفوعة جزئياً), paid (مدفوعة بالكامل)
        'academic_year',   // السنة الدراسية
        'discount_id',     // معرّف الخصم المطبّق (اختياري)
        'discount_amount', // مبلغ الخصم
    ];

    /** علاقة: الفاتورة ← الطالب (كثير لواحد). */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /** علاقة: الفاتورة ← نوع الرسوم (كثير لواحد). */
    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }

    /** علاقة: الفاتورة ← الخصم المطبّق (كثير لواحد). */
    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    /**
     * خاصية محسوبة: المبلغ المدفوع من الفاتورة.
     * يتم حسابه بجمع مبالغ جميع الإيصالات المرتبطة.
     */
    public function getPaidAmountAttribute()
    {
        return $this->receipts->sum('amount');
    }

    /**
     * خاصية محسوبة: المبلغ المتبقي من الفاتورة.
     * المعادلة: (المبلغ الإجمالي - الخصم) - المدفوع = المتبقي.
     */
    public function getRemainingAmountAttribute()
    {
        $netAmount = $this->amount - ($this->discount_amount ?? 0);
        return max(0, $netAmount - $this->paid_amount);
    }

    /**
     * علاقة: الفاتورة ← إيصالات السداد (واحد لكثير).
     * جميع الإيصالات التي تم سدادها على هذه الفاتورة.
     */
    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    /**
     * إعدادات سجل التدقيق التلقائي.
     * يسجّل جميع التغييرات على فواتير الرسوم.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "تم {$eventName} فاتورة رسوم");
    }
}
