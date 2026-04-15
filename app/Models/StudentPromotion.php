<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج ترقية الطالب - StudentPromotion Model
 * 
 * يسجّل عملية ترقية طالب من صف وشعبة إلى صف وشعبة أخرى.
 * يتم إنشاء سجل لكل عملية ترقية مع أرشفة الدرجات.
 * 
 * الجدول: student_promotions
 */
class StudentPromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',      // معرّف الطالب
        'from_class_id',   // معرّف الصف القديم
        'to_class_id',     // معرّف الصف الجديد
        'from_section_id', // معرّف الشعبة القديمة
        'to_section_id',   // معرّف الشعبة الجديدة
        'academic_year',   // السنة الدراسية التي تمت فيها الترقية
        'status',          // الحالة: promoted (مُرقّى), retained (مُعاد)
        'promoted_by',     // معرّف المستخدم الذي نفذ الترقية
        'notes',           // ملاحظات إضافية
    ];

    /** علاقة: الترقية ← الطالب (كثير لواحد). */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /** علاقة: الترقية ← الصف القديم (كثير لواحد). */
    public function fromClass()
    {
        return $this->belongsTo(SchoolClass::class, 'from_class_id');
    }

    /** علاقة: الترقية ← الصف الجديد (كثير لواحد). */
    public function toClass()
    {
        return $this->belongsTo(SchoolClass::class, 'to_class_id');
    }

    /** علاقة: الترقية ← الشعبة القديمة (كثير لواحد). */
    public function fromSection()
    {
        return $this->belongsTo(Section::class, 'from_section_id');
    }

    /** علاقة: الترقية ← الشعبة الجديدة (كثير لواحد). */
    public function toSection()
    {
        return $this->belongsTo(Section::class, 'to_section_id');
    }
}
