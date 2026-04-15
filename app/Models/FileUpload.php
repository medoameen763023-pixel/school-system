<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * نموذج رفع الملفات - FileUpload Model
 * 
 * يمثل ملفاً تعليمياً يرفعه معلم (مثل: مذكرة، عرض تقديمي، فيديو).
 * يُرفق بمادة وصف محدد ويستخدم مكتبة Spatie Media Library لإدارة الملفات.
 * 
 * الجدول: file_uploads
 */
class FileUpload extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title_ar',       // عنوان الملف بالعربية
        'title_en',       // عنوان الملف بالإنجليزية
        'description_ar', // وصف بالعربية
        'description_en', // وصف بالإنجليزية
        'category',       // تصنيف الملف (مثل: مذكرة، اختبار، فيديو)
        'subject_id',     // معرّف المادة المرتبطة
        'class_id',       // معرّف الصف المستهدف
        'uploaded_by',    // معرّف المعلم الذي رفع الملف
    ];

    /** علاقة: الملف ← المادة (كثير لواحد). */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /** علاقة: الملف ← الصف المستهدف (كثير لواحد). */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** علاقة: الملف ← المعلم الذي رفعه (كثير لواحد). */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    
    /**
     * تسجيل مجموعة الوسائط - Spatie Media Library.
     * يسمح بملف واحد فقط لكل سجل (singleFile).
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('default')
             ->singleFile();
    }
}
