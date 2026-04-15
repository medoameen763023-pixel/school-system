<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الإعلانات - Announcement Model
 * 
 * يمثل إعلاناً عاماً يُنشره المدير لفئة محددة (الكل، المعلمين، الطلاب، أولياء الأمور).
 * يدعم التعدد اللغوي للعنوان والمحتوى.
 * 
 * الجدول: announcements
 */
class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_ar',         // عنوان الإعلان بالعربية
        'title_en',         // عنوان الإعلان بالإنجليزية
        'content_ar',       // محتوى الإعلان بالعربية
        'content_en',       // محتوى الإعلان بالإنجليزية
        'target_audience',  // الفئة المستهدفة: all, teachers, students, parents
        'class_id',         // معرّف صف محدد (اختياري - لاستهداف صف معين)
        'priority',         // الأولوية: normal (عادي), urgent (عاجل)
        'start_date',       // تاريخ بداية العرض
        'end_date',         // تاريخ نهاية العرض
        'created_by',       // معرّف المستخدم المُنشئ
    ];

    /**
     * خاصية محسوبة: العنوان حسب اللغة الحالية.
     */
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{'title_' . $locale} ?? $this->title_ar;
    }

    /**
     * خاصية محسوبة: المحتوى حسب اللغة الحالية.
     */
    public function getContentAttribute()
    {
        $locale = app()->getLocale();
        return $this->{'content_' . $locale} ?? $this->content_ar;
    }

    /** علاقة: الإعلان ← المُنشئ (كثير لواحد). */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
