<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الشعبة - Section Model
 * 
 * يمثل شعبة داخل صف دراسي (مثل: شعبة أ، شعبة ب).
 * كل شعبة تتبع صفاً واحداً وتحتوي على عدة طلاب.
 * 
 * الجدول: sections
 */
class Section extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية.
     */
    protected $fillable = [
        'section_name', // اسم الشعبة (مثل: أ، ب، ج)
        'class_id',     // معرّف الصف الدراسي التابعة له
        'capacity',     // السعة القصوى للشعبة (عدد المقاعد)
        'class_teacher_id', // معرّف المعلم المربي للشعبة
    ];

    /**
     * خاصية مُحسّنة (Accessor) لتوافق الواجهات القديمة.
     * تسمح باستخدام $section->name بدلاً من $section->section_name.
     */
    public function getNameAttribute()
    {
        return $this->section_name;
    }

    /**
     * علاقة: الشعبة ← الصف الدراسي (كثير لواحد).
     * كل شعبة تتبع صفاً دراسياً واحداً.
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * علاقة: الشعبة ← الطلاب (واحد لكثير).
     * جميع الطلاب المسجلين في هذه الشعبة.
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'section_id');
    }

    /**
     * علاقة: الشعبة ← المعلم المربي (كثير لواحد).
     * المعلم المسؤول عن الشعبة وتسجيل الحضور والغياب.
     */
    public function classTeacher()
    {
        return $this->belongsTo(Teacher::class, 'class_teacher_id');
    }
}
