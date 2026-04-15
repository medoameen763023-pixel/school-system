<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج الكتاب - Book Model
 * 
 * يمثل كتاباً في مكتبة المدرسة.
 * يحتوي على معلومات الكتاب (العنوان، المؤلف، ISBN) ومعلومات النسخ المتاحة.
 * يدعم التعدد اللغوي للعنوان والوصف.
 * 
 * الجدول: books
 */
class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'title_ar',         // عنوان الكتاب بالعربية
        'title_en',         // عنوان الكتاب بالإنجليزية
        'author',           // اسم المؤلف
        'isbn',             // رقم ISBN الدولي
        'category',         // التصنيف (مثل: علمي، أدبي، ديني)
        'subject_id',       // معرّف المادة المرتبطة (اختياري)
        'file_path',        // مسار ملف الكتاب الإلكتروني (PDF)
        'cover_image',      // مسار صورة الغلاف
        'description_ar',   // وصف الكتاب بالعربية
        'description_en',   // وصف الكتاب بالإنجليزية
        'downloads_count',  // عدد مرات التحميل
        'total_copies',     // إجمالي عدد النسخ
        'available_copies', // عدد النسخ المتاحة حالياً
        'added_by',         // معرّف المستخدم الذي أضاف الكتاب
    ];

    /** علاقة: الكتاب ← المادة المرتبطة (كثير لواحد). */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /** علاقة: الكتاب ← المستخدم الذي أضافه (كثير لواحد). */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /** علاقة: الكتاب ← جميع عمليات الاستعارة (واحد لكثير). */
    public function borrowings()
    {
        return $this->hasMany(BookBorrowing::class, 'book_id');
    }

    /**
     * علاقة: الكتاب ← الاستعارات النشطة فقط (واحد لكثير مع تصفية).
     * تعيد فقط الاستعارات التي لم يتم إرجاعها بعد.
     */
    public function activeBorrowings()
    {
        return $this->hasMany(BookBorrowing::class, 'book_id')
                    ->whereIn('status', ['borrowed', 'overdue']);
    }

    /**
     * خاصية محسوبة: العنوان حسب اللغة الحالية.
     * يعرض العنوان العربي أو الإنجليزي تلقائياً حسب لغة الموقع.
     */
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{'title_' . $locale} ?? $this->title_ar;
    }

    /**
     * خاصية محسوبة: الوصف حسب اللغة الحالية.
     */
    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{'description_' . $locale} ?? $this->description_ar;
    }
}
