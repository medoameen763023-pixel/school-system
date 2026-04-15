<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * نموذج الطالب - Student Model
 * 
 * يمثل بيانات الطالب المدرسية المرتبطة بحساب مستخدم.
 * كل طالب ينتمي لصف (class) وشعبة (section).
 * يتم تسجيل جميع التغييرات تلقائياً في سجل التدقيق.
 * 
 * الجدول: students
 */
class Student extends Model
{
    use HasFactory, LogsActivity;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'user_id',        // معرّف حساب المستخدم المرتبط
        'student_id',     // الرقم التعريفي الفريد للطالب (كود الطالب)
        'full_name_ar',   // الاسم الكامل بالعربية
        'full_name_en',   // الاسم الكامل بالإنجليزية
        'class_id',       // معرّف الصف الدراسي
        'section_id',     // معرّف الشعبة
        'date_of_birth',  // تاريخ الميلاد
        'gender',         // الجنس: male أو female
        'parent_name',    // اسم ولي الأمر
        'parent_phone',   // هاتف ولي الأمر
        'address',        // العنوان / الحي السكني
        'status',         // الحالة: active, inactive, graduated, transferred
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
     * إعدادات سجل التدقيق التلقائي.
     * يسجّل جميع التغييرات على الحقول القابلة للتعبئة والقيم القديمة والجديدة.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()                                    // تسجيل جميع الحقول
            ->logOnlyDirty()                              // تسجيل الحقول المتغيرة فقط
            ->dontSubmitEmptyLogs()                       // عدم تسجيل تغييرات فارغة
            ->setDescriptionForEvent(fn(string $eventName) => "تم {$eventName} طالب");
    }

    /**
     * علاقة: الطالب ← حساب المستخدم (كثير لواحد).
     * كل طالب مرتبط بحساب مستخدم واحد لتسجيل الدخول.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة: الطالب ← الصف الدراسي (كثير لواحد).
     * كل طالب ينتمي لصف واحد (مثل: الصف الأول).
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * علاقة: الطالب ← الشعبة (كثير لواحد).
     * كل طالب ينتمي لشعبة واحدة (مثل: شعبة أ).
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * علاقة: الطالب ← أولياء أموره (كثير لكثير).
     * عبر جدول وسيط parent_students يمكن أن يكون للطالب أكثر من ولي أمر.
     */
    public function parents()
    {
        return $this->belongsToMany(User::class, 'parent_students', 'student_id', 'parent_id');
    }

    /**
     * علاقة: الطالب ← سجلات الحضور (واحد لكثير).
     * جميع سجلات حضور وغياب الطالب.
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * علاقة: الطالب ← الدرجات (واحد لكثير).
     * جميع درجات الطالب في مختلف المواد والامتحانات.
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * علاقة: الطالب ← سجلات الترقية (واحد لكثير).
     * جميع عمليات ترقية الطالب من صف لآخر.
     */
    public function promotions()
    {
        return $this->hasMany(StudentPromotion::class);
    }

    /**
     * علاقة: الطالب ← أرشيف الدرجات (واحد لكثير).
     * الدرجات المؤرشفة من السنوات الدراسية السابقة.
     */
    public function gradeArchives()
    {
        return $this->hasMany(GradeArchive::class);
    }
}
