<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الواجبات المنزلية - Homework Model
 * 
 * يمثل واجباً منزلياً يُعيّنه معلم لصف وشعبة ومادة محددة.
 * يمكن إرفاق ملف مع الواجب ويتم تحديد موعد تسليم.
 * 
 * الجدول: homework
 */
class Homework extends Model
{
    use HasFactory;

    /**
     * تحديد اسم الجدول يدوياً (كلمة homework لا تجمع تلقائياً في Laravel).
     */
    protected $table = 'homework';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'title',       // عنوان الواجب
        'description', // وصف / تفاصيل الواجب
        'class_id',    // معرّف الصف المُستهدف
        'section_id',  // معرّف الشعبة المُستهدفة
        'subject_id',  // معرّف المادة
        'teacher_id',  // معرّف المعلم الذي أنشأ الواجب
        'due_date',    // تاريخ آخر موعد للتسليم
        'attachment',  // مسار ملف مرفق (اختياري)
        'status',      // الحالة: active, expired
    ];

    /**
     * تحويل أنواع البيانات - تحويل تاريخ التسليم لكائن Carbon.
     */
    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * علاقة: الواجب ← المعلم الذي أنشأه (كثير لواحد).
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * علاقة: الواجب ← المادة الدراسية (كثير لواحد).
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * علاقة: الواجب ← الصف المُستهدف (كثير لواحد).
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * علاقة: الواجب ← الشعبة المُستهدفة (كثير لواحد).
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
