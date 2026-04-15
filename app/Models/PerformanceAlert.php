<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج تنبيه الأداء - Performance Alert Model
 *
 * يمثل تنبيه مرسل لمعلم بناءً على تنبؤ بتراجع أداء طالب.
 *
 * الجدول: performance_alerts
 */
class PerformanceAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'prediction_id',
        'user_id',
        'type',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * علاقة: التنبيه ← التنبؤ
     */
    public function prediction(): BelongsTo
    {
        return $this->belongsTo(PerformancePrediction::class, 'prediction_id');
    }

    /**
     * علاقة: التنبيه ← المعلم المستلم
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * تحديد كمقروء
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * نطاق: غير مقروءة
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
