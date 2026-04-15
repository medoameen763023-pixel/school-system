<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج المادة الدراسية - Subject Model
 * 
 * يمثل المواد الدراسية المتاحة (مثل: رياضيات، علوم، لغة عربية).
 * ترتبط بالمعلمين عبر جدول وسيط teacher_subjects.
 * 
 * الجدول: subjects
 */
class Subject extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'name_ar', // اسم المادة بالعربية
        'name_en', // اسم المادة بالإنجليزية
        'code',    // رمز المادة (مثل: MATH101)
    ];

    /**
     * النطاق العام - ترتيب تلقائي أبجدياً حسب الاسم العربي.
     */
    protected static function booted()
    {
        static::addGlobalScope('order', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $builder->orderBy('name_ar', 'asc');
        });
    }

    /**
     * علاقة: المادة ← المعلمون الذين يدرّسونها (كثير لكثير).
     * عبر جدول teacher_subjects مع معلومات الصف والشعبة.
     */
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_subjects', 'subject_id', 'teacher_id')
                    ->withPivot('class_id', 'section_id');
    }

    /**
     * علاقة: المادة ← الدرجات (واحد لكثير).
     * جميع درجات الطلاب في هذه المادة.
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * علاقة: المادة ← الصفوف التي تُدرّس فيها (كثير لكثير).
     * يتم استخراج الصفوف من جدول teacher_subjects.
     */
    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'teacher_subjects', 'subject_id', 'class_id')
                    ->distinct();
    }
}
