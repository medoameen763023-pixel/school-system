<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج المعلم - Teacher Model
 * 
 * يمثل بيانات المعلم المهنية والمالية.
 * كل معلم مرتبط بحساب مستخدم ويُدرّس عدة مواد.
 * 
 * الجدول: teachers
 */
class Teacher extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'user_id',        // معرّف حساب المستخدم المرتبط
        'employee_id',    // الرقم الوظيفي
        'full_name_ar',   // الاسم الكامل بالعربية
        'full_name_en',   // الاسم الكامل بالإنجليزية
        'specialization', // التخصص (مثل: رياضيات، لغة عربية)
        'phone',          // رقم الهاتف
        'hire_date',      // تاريخ التعيين
        'status',         // الحالة: active, inactive
        'salary',         // الراتب الأساسي
        'job_title',      // المسمى الوظيفي
        'contract_type',  // نوع العقد: permanent, temporary
        'national_id',    // رقم الهوية الوطنية
        'bank_account',   // رقم الحساب البنكي
    ];

    /**
     * النطاق العام - ترتيب تلقائي أبجدياً حسب الاسم العربي.
     */
    protected static function booted()
    {
        static::addGlobalScope('order', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $builder->orderBy('full_name_ar', 'asc');
        });
    }

    /**
     * علاقة: المعلم ← حساب المستخدم (كثير لواحد).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة: المعلم ← المواد التي يدرّسها (كثير لكثير).
     * عبر جدول وسيط teacher_subjects مع معلومات إضافية (الصف والشعبة).
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subjects', 'teacher_id', 'subject_id')
                    ->withPivot('class_id', 'section_id');
    }

    /**
     * علاقة: المعلم ← الملفات المرفوعة (واحد لكثير).
     * جميع الملفات التي رفعها المعلم للطلاب.
     */
    public function fileUploads()
    {
        return $this->hasMany(FileUpload::class, 'uploaded_by');
    }

    /**
     * علاقة: المعلم ← السلف (واحد لكثير - متعددة الأشكال).
     * السلف المالية المرتبطة بهذا المعلم عبر علاقة morphMany.
     */
    public function advances()
    {
        return $this->morphMany(EmployeeAdvance::class, 'advanceable');
    }

    /**
     * علاقة: المعلم ← قسائم الرواتب (واحد لكثير - متعددة الأشكال).
     * قسائم الرواتب الشهرية لهذا المعلم.
     */
    public function payrollSlips()
    {
        return $this->morphMany(PayrollSlip::class, 'employee');
    }
}
