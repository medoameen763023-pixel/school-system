<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج نوع الرسوم - FeeType Model
 * 
 * يمثل تصنيف رسوم دراسية (مثل: رسوم دراسية، كتب، نقل، نشاط).
 * يتم استخدامه عند إنشاء فواتير الرسوم للطلاب.
 * 
 * الجدول: fee_types
 */
class FeeType extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'name_ar',       // اسم نوع الرسوم بالعربية (مثل: رسوم دراسية)
        'name_en',       // اسم نوع الرسوم بالإنجليزية
        'amount',        // المبلغ الافتراضي لهذا النوع
        'description',   // وصف إضافي
        'academic_year', // السنة الدراسية
    ];

    /**
     * علاقة: نوع الرسوم ← الفواتير الصادرة (واحد لكثير).
     * جميع الفواتير التي تم إصدارها من هذا النوع.
     */
    public function invoices()
    {
        return $this->hasMany(FeeInvoice::class);
    }
}
