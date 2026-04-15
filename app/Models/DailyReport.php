<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج التقرير اليومي - DailyReport Model
 * 
 * يمثل تقريراً يومياً يكتبه المعلم عن الحصة (عنوان الدرس، المحتوى، الواجب المعطى).
 * يُستخدم لمتابعة سير العملية التعليمية.
 * 
 * الجدول: daily_reports
 */
class DailyReport extends Model
{
    protected $table = 'daily_reports';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'teacher_id',         // معرّف المعلم كاتب التقرير
        'class_id',           // معرّف الصف
        'section_id',         // معرّف الشعبة
        'subject_id',         // معرّف المادة
        'report_date',        // تاريخ التقرير
        'lesson_title',       // عنوان الدرس
        'lesson_content',     // محتوى الدرس
        'topics_covered',     // المواضيع التي تمت تغطيتها
        'homework_assigned',  // الواجب المنزلي المُعطى
        'notes',              // ملاحظات إضافية
    ];

    /** تحويل التاريخ لكائن Carbon. */
    protected $casts = [
        'report_date' => 'date',
    ];

    /** علاقة: التقرير ← المعلم (كثير لواحد). */
    public function teacher() { return $this->belongsTo(Teacher::class); }

    /** علاقة: التقرير ← الصف (كثير لواحد). */
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }

    /** علاقة: التقرير ← الشعبة (كثير لواحد). */
    public function section() { return $this->belongsTo(Section::class); }

    /** علاقة: التقرير ← المادة (كثير لواحد). */
    public function subject() { return $this->belongsTo(Subject::class); }
}
