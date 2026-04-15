<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج التقرير الذكي - AiReport Model
 *
 * يمثل تقرير أداء مولّد تلقائياً بالعربية.
 * أنواع التقارير:
 *   - student: تقرير شهري لطالب واحد (درجات + حضور + سلوك + توصيات)
 *   - class: تقرير أداء صف كامل (متوسطات + أفضل/أضعف الطلاب)
 *   - executive: ملخص تنفيذي شامل للمدير عن أداء المدرسة
 *
 * الجدول: ai_reports
 */
class AiReport extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'type',          // نوع التقرير: student, class, executive
        'student_id',    // معرّف الطالب (للتقارير الفردية)
        'class_id',      // معرّف الصف
        'section_id',    // معرّف الشعبة
        'month',         // الشهر بصيغة YYYY-MM
        'academic_year', // السنة الدراسية
        'semester',      // الفصل الدراسي
        'content',       // البيانات المُهيكلة JSON
        'narrative',     // النص التحليلي بالعربية
        'generated_by',  // معرّف المستخدم الذي أنشأ التقرير
    ];

    /**
     * تحويل أنواع البيانات تلقائياً.
     */
    protected $casts = [
        'content' => 'array',
    ];

    // ══════════════════════════════════════════════════════════════
    //  العلاقات (Relationships)
    // ══════════════════════════════════════════════════════════════

    /**
     * علاقة: التقرير ← الطالب (كثير لواحد).
     * فقط لتقارير نوع "student".
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * علاقة: التقرير ← الصف الدراسي (كثير لواحد).
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * علاقة: التقرير ← الشعبة (كثير لواحد).
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * علاقة: التقرير ← المستخدم الذي أنشأه (كثير لواحد).
     */
    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    // ══════════════════════════════════════════════════════════════
    //  النطاقات (Scopes)
    // ══════════════════════════════════════════════════════════════

    /**
     * تصفية حسب النوع (student, class, executive).
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * تصفية حسب الشهر.
     */
    public function scopeForMonth($query, string $month)
    {
        return $query->where('month', $month);
    }
}
