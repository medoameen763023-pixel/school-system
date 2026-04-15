<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج حدث التقويم - CalendarEvent Model
 * 
 * يمثل حدثاً في التقويم المدرسي (إجازة، اختبار، نشاط، اجتماع...).
 * يدعم التعدد اللغوي ويمكن تخصيص لون لكل حدث.
 * 
 * الجدول: calendar_events
 */
class CalendarEvent extends Model
{
    use HasFactory;

    protected $table = 'calendar_events';

    protected $fillable = [
        'title_ar',       // عنوان الحدث بالعربية
        'title_en',       // عنوان الحدث بالإنجليزية
        'description_ar', // وصف الحدث بالعربية
        'description_en', // وصف الحدث بالإنجليزية
        'start_date',     // تاريخ البداية
        'end_date',       // تاريخ النهاية
        'type',           // نوع الحدث: holiday, exam, activity, meeting
        'color',          // لون الحدث في التقويم (Hex مثل: #FF5733)
        'created_by',     // معرّف المُنشئ
    ];

    /** تحويل التواريخ لكائنات Carbon. */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /** علاقة: الحدث ← المُنشئ (كثير لواحد). */
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    /** خاصية محسوبة: العنوان حسب اللغة الحالية. */
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        return $this->{'title_' . $locale} ?? $this->title_ar;
    }

    /** خاصية محسوبة: الوصف حسب اللغة الحالية. */
    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->{'description_' . $locale} ?? $this->description_ar;
    }
}
