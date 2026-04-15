<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الصف الدراسي - SchoolClass Model
 * 
 * يمثل الصفوف الدراسية (مثل: الصف الأول، الصف الثاني، إلخ).
 * كل صف يحتوي على عدة شُعب (Sections) وعدة طلاب.
 * 
 * الجدول: classes
 */
class SchoolClass extends Model
{
    use HasFactory;

    /**
     * تحديد اسم الجدول يدوياً لأن Laravel يتوقع "school_classes"
     * بينما الجدول الفعلي هو "classes".
     */
    protected $table = 'classes';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'name_ar',     // اسم الصف بالعربية (مثل: الصف الأول)
        'name_en',     // اسم الصف بالإنجليزية (مثل: Grade 1)
        'level',       // المرحلة: elementary (ابتدائي), middle (متوسط), high (ثانوي)
        'grade_level', // رقم المستوى الدراسي (للترتيب: 1, 2, 3...)
    ];

    /**
     * النطاق العام - ترتيب تلقائي حسب المستوى ثم الاسم.
     * يضمن ظهور الصفوف مرتبة من الأول للأخير دائماً.
     */
    protected static function booted()
    {
        static::addGlobalScope('order', function (\Illuminate\Database\Eloquent\Builder $builder) {
            $builder->orderBy('grade_level', 'asc')->orderBy('name_ar', 'asc');
        });
    }

    /**
     * علاقة: الصف ← الشُعب (واحد لكثير).
     * كل صف يحتوي على عدة شعب (أ، ب، ج...).
     */
    public function sections()
    {
        return $this->hasMany(Section::class, 'class_id');
    }

    /**
     * علاقة: الصف ← الطلاب (واحد لكثير).
     * جميع الطلاب المسجلين في هذا الصف.
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    /**
     * علاقة: الصف ← المواد المُدرّسة فيه (كثير لكثير).
     * عبر جدول teacher_subjects يتم معرفة أي مواد تُدرّس في هذا الصف.
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subjects', 'class_id', 'subject_id')
                    ->withPivot('teacher_id')
                    ->distinct();
    }
}
