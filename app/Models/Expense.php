<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * نموذج المصروفات - Expense Model
 * 
 * يسجّل المصاريف المالية للمدرسة (مشتريات، صيانة، رواتب، إلخ).
 * يدعم الحذف المرن (SoftDeletes) للحفاظ على السجل المالي.
 * يمكن إرفاق صورة الفاتورة/الإيصال مع المصروف.
 * 
 * الجدول: expenses
 */
class Expense extends Model
{
    use SoftDeletes;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'expense_category_id', // معرّف تصنيف المصروف
        'amount',              // المبلغ
        'date',                // تاريخ المصروف
        'title',               // عنوان / بيان المصروف
        'description',         // وصف تفصيلي
        'receipt_attachment',  // مسار صورة الإيصال/الفاتورة المرفقة
        'recorded_by',         // معرّف المستخدم الذي سجّل المصروف
    ];

    /** علاقة: المصروف ← التصنيف (كثير لواحد). */
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    /** علاقة: المصروف ← المستخدم المُسجّل (كثير لواحد). */
    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
