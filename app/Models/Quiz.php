<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الاختبار الإلكتروني - Quiz Model
 * 
 * يمثل اختباراً إلكترونياً يُنشئه معلم ويحله الطلاب عبر النظام.
 * الأسئلة تُخزّن كمصفوفة JSON وتتضمن الخيارات والإجابات الصحيحة.
 * 
 * الجدول: quizzes
 */
class Quiz extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'title',            // عنوان الاختبار
        'description',      // وصف / تعليمات الاختبار
        'class_id',         // معرّف الصف المستهدف
        'section_id',       // معرّف الشعبة المستهدفة
        'subject_id',       // معرّف المادة
        'teacher_id',       // معرّف المعلم المُنشئ
        'questions',        // الأسئلة كمصفوفة JSON (نص السؤال، الخيارات، الإجابة الصحيحة)
        'start_time',       // وقت بداية الاختبار
        'end_time',         // وقت نهاية الاختبار
        'duration_minutes', // المدة بالدقائق
        'quiz_date',        // تاريخ الاختبار
        'total_marks',      // الدرجة الكلية للاختبار
        'status',           // الحالة: active, inactive, completed
    ];

    /**
     * تحويل حقل الأسئلة من JSON إلى مصفوفة PHP تلقائياً.
     */
    protected $casts = [
        'questions' => 'array',
    ];

    /** علاقة: الاختبار ← المعلم المُنشئ (كثير لواحد). */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /** علاقة: الاختبار ← المادة الدراسية (كثير لواحد). */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /** علاقة: الاختبار ← الصف المستهدف (كثير لواحد). */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** علاقة: الاختبار ← الشعبة المستهدفة (كثير لواحد). */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
