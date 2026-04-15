<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * نموذج إيصال السداد - Receipt Model
 * 
 * يمثل عملية سداد (جزئية أو كاملة) على فاتورة رسوم.
 * كل إيصال مرتبط بفاتورة واحدة وبطالب واحد.
 * يتم تسجيل جميع التغييرات تلقائياً في سجل التدقيق.
 * 
 * الجدول: receipts
 */
class Receipt extends Model
{
    use HasFactory, LogsActivity;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'student_id',      // معرّف الطالب
        'fee_invoice_id',  // معرّف الفاتورة المسدّد عليها
        'amount',          // المبلغ المدفوع في هذا الإيصال
        'receipt_date',    // تاريخ السداد
        'description',     // وصف / ملاحظات
        'academic_year',   // السنة الدراسية
    ];

    /** علاقة: الإيصال ← الطالب (كثير لواحد). */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /** علاقة: الإيصال ← الفاتورة (كثير لواحد). */
    public function feeInvoice()
    {
        return $this->belongsTo(FeeInvoice::class);
    }

    /**
     * إعدادات سجل التدقيق التلقائي.
     * يسجّل جميع التغييرات على إيصالات السداد.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "تم {$eventName} إيصال سداد");
    }
}
