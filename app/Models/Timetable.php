<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج الجدول المدرسي - Timetable Model
 * 
 * يمثل حصة دراسية واحدة في الجدول (يوم + حصة + مادة + معلم + صف + شعبة).
 * يتم بناء الجدول الأسبوعي من مجموعة سجلات من هذا النموذج.
 * 
 * الجدول: timetables
 */
class Timetable extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'class_id',       // معرّف الصف الدراسي
        'section_id',     // معرّف الشعبة
        'subject_id',     // معرّف المادة
        'teacher_id',     // معرّف المعلم
        'day_of_week',    // اليوم: 0 (أحد) إلى 6 (سبت)
        'period_number',  // رقم الحصة (1, 2, 3...)
        'start_time',     // وقت بداية الحصة
        'end_time',       // وقت نهاية الحصة
        'room',           // رقم أو اسم القاعة
        'semester',       // الفصل الدراسي
        'academic_year',  // السنة الدراسية
    ];

    /**
     * علاقة: الحصة ← الصف الدراسي (كثير لواحد).
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * علاقة: الحصة ← الشعبة (كثير لواحد).
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * علاقة: الحصة ← المادة الدراسية (كثير لواحد).
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * علاقة: الحصة ← المعلم (كثير لواحد).
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }
}
