<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الحضور والغياب - Attendance Model
 * 
 * يسجل حضور وغياب الطلاب والمعلمين يومياً.
 * يستخدم علاقة متعددة الأشكال (Polymorphic) ليعمل مع الطلاب والمعلمين معاً.
 * 
 * الجدول: attendances
 */
class Attendance extends Model
{
    use HasFactory;

    /**
     * تحديد اسم الجدول يدوياً.
     */
    protected $table = 'attendances';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'attendable_type', // نوع الكيان: App\Models\Student أو App\Models\Teacher
        'attendable_id',   // معرّف الطالب أو المعلم
        'class_id',        // معرّف الصف (للطلاب فقط)
        'section_id',      // معرّف الشعبة (للطلاب فقط)
        'date',            // تاريخ اليوم
        'status',          // الحالة: present (حاضر), absent (غائب), late (متأخر), excused (معذور)
        'check_in',        // وقت الحضور
        'check_out',       // وقت الانصراف
        'notes',           // ملاحظات إضافية
        'recorded_by',     // معرّف المستخدم الذي سجّل الحضور
    ];

    /**
     * تحويل أنواع البيانات - تحويل التاريخ لكائن Carbon.
     */
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * علاقة متعددة الأشكال (Polymorphic).
     * تعيد الكيان المرتبط (طالب أو معلم) بناءً على attendable_type.
     */
    public function attendable()
    {
        return $this->morphTo();
    }

    /**
     * علاقة: سجل الحضور ← المستخدم الذي سجّله (كثير لواحد).
     */
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
