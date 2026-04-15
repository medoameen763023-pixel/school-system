<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * نموذج تصنيف المصروفات - ExpenseCategory Model
 * 
 * يمثل فئة لتصنيف المصروفات (مثل: مشتريات، صيانة، مرافق، نثريات).
 * يدعم الحذف المرن (SoftDeletes).
 * 
 * الجدول: expense_categories
 */
class ExpenseCategory extends Model
{
    use SoftDeletes;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'name_ar',     // اسم التصنيف بالعربية
        'name_en',     // اسم التصنيف بالإنجليزية
        'description', // وصف التصنيف
    ];

    /**
     * علاقة: التصنيف ← المصروفات التابعة له (واحد لكثير).
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
