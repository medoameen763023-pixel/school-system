<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الخصومات - Discount Model
 * 
 * يمثل نوع خصم يمكن تطبيقه على فواتير الرسوم (مثل: خصم أخوة، خصم تفوق).
 * يمكن أن يكون نسبة مئوية أو مبلغ ثابت.
 * 
 * الجدول: discounts
 */
class Discount extends Model
{
    use HasFactory;
    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'name_ar',     // اسم الخصم بالعربية (مثل: خصم أخوة)
        'name_en',     // اسم الخصم بالإنجليزية
        'type',        // نوع الخصم: percentage (نسبة مئوية) أو fixed (مبلغ ثابت)
        'value',       // قيمة الخصم (نسبة أو مبلغ حسب النوع)
        'description', // وصف إضافي
        'is_active',   // هل الخصم مفعّل؟
    ];

    /**
     * علاقة: الخصم ← الفواتير المطبّق عليها (واحد لكثير).
     */
    public function invoices()
    {
        return $this->hasMany(FeeInvoice::class);
    }
}
