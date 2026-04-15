<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الموظف - Employee Model
 * 
 * يمثل موظفاً غير معلم في المدرسة (إداري، حارس، سائق، عامل صيانة...).
 * له نفس البنية المالية للمعلم (راتب + سلف + قسائم رواتب).
 * 
 * الجدول: employees
 */
class Employee extends Model
{
    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'user_id',        // معرّف حساب المستخدم المرتبط (اختياري)
        'full_name_ar',   // الاسم الكامل بالعربية
        'full_name_en',   // الاسم الكامل بالإنجليزية
        'employee_id',    // الرقم الوظيفي
        'job_title',      // المسمى الوظيفي
        'department',     // القسم / الإدارة
        'phone',          // رقم الهاتف
        'salary',         // الراتب الأساسي
        'contract_type',  // نوع العقد: permanent (دائم), temporary (مؤقت)
        'hire_date',      // تاريخ التعيين
        'national_id',    // رقم الهوية
        'bank_account',   // رقم الحساب البنكي
        'status',         // الحالة: active, inactive
    ];

    /** ترتيب تلقائي أبجدياً. */
    protected static function booted()
    {
        static::addGlobalScope('order', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $builder->orderBy('full_name_ar', 'asc');
        });
    }

    /** علاقة: الموظف ← حساب المستخدم (كثير لواحد). */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة: الموظف ← السلف (واحد لكثير - متعددة الأشكال).
     * نفس جدول السلف يُستخدم للمعلمين والموظفين عبر morphMany.
     */
    public function advances()
    {
        return $this->morphMany(EmployeeAdvance::class, 'advanceable');
    }

    /**
     * علاقة: الموظف ← قسائم الرواتب (واحد لكثير - متعددة الأشكال).
     */
    public function payrollSlips()
    {
        return $this->morphMany(PayrollSlip::class, 'employee');
    }
}
