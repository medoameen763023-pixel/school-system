<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج جدول الامتحانات - ExamSchedule Model
 * 
 * يمثل موعد امتحان محدد (مادة + صف + تاريخ + وقت + قاعة).
 * يُنشئه المدير لتنظيم مواعيد الامتحانات الرسمية.
 * 
 * الجدول: exam_schedules
 */
class ExamSchedule extends Model
{
    protected $table = 'exam_schedules';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'subject_id',     // معرّف المادة
        'class_id',       // معرّف الصف
        'section_id',     // معرّف الشعبة
        'exam_type',      // نوع الامتحان: monthly_1, monthly_2, monthly_3, final
        'exam_date',      // تاريخ الامتحان
        'start_time',     // وقت البداية
        'end_time',       // وقت النهاية
        'room',           // القاعة / الغرفة
        'semester',       // الفصل الدراسي
        'academic_year',  // السنة الدراسية
        'notes',          // ملاحظات إضافية
        'created_by',     // معرّف المستخدم الذي أنشأ الجدول
    ];

    /**
     * تحويل تاريخ الامتحان لكائن Carbon.
     */
    protected $casts = [
        'exam_date' => 'date',
    ];

    /** علاقة: الامتحان ← المادة (كثير لواحد). */
    public function subject() { return $this->belongsTo(Subject::class); }

    /** علاقة: الامتحان ← الصف (كثير لواحد). */
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }

    /** علاقة: الامتحان ← الشعبة (كثير لواحد). */
    public function section() { return $this->belongsTo(Section::class); }

    /** علاقة: الامتحان ← المُنشئ (كثير لواحد). */
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
