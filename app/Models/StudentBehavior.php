<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج سلوك الطالب - StudentBehavior Model
 * 
 * يسجّل ملاحظات السلوك الإيجابي والسلبي للطلاب.
 * كل سجل يتضمن نقاطاً (موجبة للإيجابي، سالبة للسلبي).
 * 
 * الجدول: student_behavior
 */
class StudentBehavior extends Model
{
    protected $table = 'student_behavior';

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'student_id',   // معرّف الطالب
        'teacher_id',   // معرّف المعلم المُسجّل
        'type',         // النوع: positive (إيجابي) أو negative (سلبي)
        'category',     // تصنيف السلوك (مثل: انضباط، تعاون، إزعاج)
        'description',  // وصف تفصيلي للسلوك
        'points',       // عدد النقاط (+5 للإيجابي، -3 للسلبي مثلاً)
        'date',         // تاريخ تسجيل السلوك
    ];

    /** تحويل التاريخ لكائن Carbon. */
    protected $casts = [
        'date' => 'date',
    ];

    /** علاقة: سجل السلوك ← الطالب (كثير لواحد). */
    public function student() { return $this->belongsTo(Student::class); }

    /** علاقة: سجل السلوك ← المعلم المُسجّل (كثير لواحد). */
    public function teacher() { return $this->belongsTo(Teacher::class); }
}
