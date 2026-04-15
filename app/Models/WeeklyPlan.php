<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الخطة الأسبوعية - WeeklyPlan Model
 * 
 * يمثل خطة تحضير أسبوعية يُعدّها المعلم وترسل للإدارة للموافقة.
 * تحتوي على الأهداف التعليمية وتفاصيل الخطة لكل أسبوع.
 * 
 * الجدول: weekly_plans
 */
class WeeklyPlan extends Model
{
    protected $table = 'weekly_plans';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'teacher_id',    // معرّف المعلم
        'subject_id',    // معرّف المادة
        'class_id',      // معرّف الصف
        'section_id',    // معرّف الشعبة
        'week_start',    // تاريخ بداية الأسبوع
        'week_end',      // تاريخ نهاية الأسبوع
        'objectives',    // الأهداف التعليمية للأسبوع
        'plan_details',  // تفاصيل الخطة (محتوى الدروس والأنشطة)
        'status',        // الحالة: draft (مسودة), submitted (مُرسلة), approved (معتمدة), rejected (مرفوضة)
    ];

    /** تحويل التواريخ لكائن Carbon. */
    protected $casts = [
        'week_start' => 'date',
        'week_end' => 'date',
    ];

    /** علاقة: الخطة ← المعلم (كثير لواحد). */
    public function teacher() { return $this->belongsTo(Teacher::class); }

    /** علاقة: الخطة ← المادة (كثير لواحد). */
    public function subject() { return $this->belongsTo(Subject::class); }

    /** علاقة: الخطة ← الصف (كثير لواحد). */
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }

    /** علاقة: الخطة ← الشعبة (كثير لواحد). */
    public function section() { return $this->belongsTo(Section::class); }
}
