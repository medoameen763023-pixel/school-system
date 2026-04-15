<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج أرشيف الدرجات - GradeArchive Model
 * 
 * يحفظ نسخة من درجات الطالب عند ترقيته لصف أعلى.
 * يتم نقل الدرجات من جدول grades إلى هنا للحفاظ على السجل التاريخي.
 * 
 * الجدول: grade_archives
 */
class GradeArchive extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'student_id',     // معرّف الطالب
        'subject_id',     // معرّف المادة
        'exam_type',      // نوع الامتحان
        'grade',          // الدرجة المحصّلة
        'max_grade',      // الدرجة العظمى
        'semester',       // الفصل الدراسي
        'academic_year',  // السنة الدراسية
        'notes',          // ملاحظات
        'recorded_by',    // معرّف المعلم المسجّل
        'archived_at',    // تاريخ الأرشفة
    ];

    /**
     * علاقة: الدرجة المؤرشفة ← الطالب (كثير لواحد).
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * علاقة: الدرجة المؤرشفة ← المادة (كثير لواحد).
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
