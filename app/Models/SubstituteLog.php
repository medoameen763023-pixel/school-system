<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * نموذج سجل البدائل المؤقتة - SubstituteLog
 *
 * يتتبع كل عملية تبديل مؤقت لمعلم، مع حفظ المعلم الأصلي
 * حتى نتمكن من إرجاع الجدول لحالته الأصلية.
 */
class SubstituteLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'timetable_id',
        'original_teacher_id',
        'substitute_teacher_id',
        'day_of_week',
        'period_number',
        'date',
        'status',
        'applied_by',
        'reverted_at',
    ];

    protected $casts = [
        'date' => 'date',
        'reverted_at' => 'datetime',
    ];

    /**
     * علاقة: السجل ← الحصة في الجدول
     */
    public function timetable()
    {
        return $this->belongsTo(Timetable::class);
    }

    /**
     * علاقة: السجل ← المعلم الأصلي
     */
    public function originalTeacher()
    {
        return $this->belongsTo(Teacher::class, 'original_teacher_id');
    }

    /**
     * علاقة: السجل ← المعلم البديل
     */
    public function substituteTeacher()
    {
        return $this->belongsTo(Teacher::class, 'substitute_teacher_id');
    }

    /**
     * نطاق: جلب التبديلات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
