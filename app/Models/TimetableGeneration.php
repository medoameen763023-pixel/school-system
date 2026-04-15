<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج عملية توليد الجدول الذكي - Timetable Generation Model
 *
 * يمثل عملية توليد جدول حصص ذكي مع إعداداتها ونتائجها.
 *
 * الجدول: timetable_generations
 */
class TimetableGeneration extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'semester',
        'academic_year',
        'status',
        'config',
        'stats',
        'generated_data',
        'generated_by',
        'published_at',
        'error_log',
    ];

    protected $casts = [
        'config' => 'array',
        'stats' => 'array',
        'generated_data' => 'array',
        'published_at' => 'datetime',
    ];

    /**
     * علاقة: العملية ← المستخدم الذي أنشأها
     */
    public function generatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * هل تم النشر؟
     */
    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at !== null;
    }

    /**
     * هل اكتمل التوليد؟
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * الحصول على لون الحالة
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'published' => '#10b981',
            'completed' => '#3b82f6',
            'generating' => '#f59e0b',
            'failed' => '#ef4444',
            default => '#94a3b8',
        };
    }
}
