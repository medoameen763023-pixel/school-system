<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * نموذج التنبؤ بالأداء الأكاديمي - Performance Prediction Model
 *
 * يمثل نتيجة تحليل مسار طالب ومؤشر الخطر لتراجع مستواه.
 * يحتوي على مؤشر خطر (0-100) ومستوى (low/medium/high/critical)
 * مع العوامل المؤثرة بصيغة JSON.
 *
 * الجدول: performance_predictions
 */
class PerformancePrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'risk_level',
        'risk_score',
        'factors',
        'prediction_text',
        'is_acknowledged',
        'acknowledged_by',
        'acknowledged_at',
        'academic_year',
        'semester',
        // حقول المتابعة المتقدمة
        'status',             // حالة المتابعة: new, under_review, resolved
        'teacher_notes',      // ملاحظات المعلم
        'action_taken',       // الإجراء المتخذ
        'follow_up_date',     // تاريخ المراجعة القادم
        'parent_notified',    // هل تم إشعار ولي الأمر
        'parent_notified_at', // تاريخ إشعار ولي الأمر
        'follow_up_notes',    // ملاحظات المتابعة اللاحقة
    ];

    protected $casts = [
        'factors' => 'array',
        'follow_up_notes' => 'array',
        'is_acknowledged' => 'boolean',
        'parent_notified' => 'boolean',
        'acknowledged_at' => 'datetime',
        'parent_notified_at' => 'datetime',
        'follow_up_date' => 'date',
        'risk_score' => 'integer',
    ];

    /**
     * علاقة: التنبؤ ← الطالب
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * علاقة: التنبؤ ← المادة (اختياري)
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * علاقة: التنبؤ ← المستخدم الذي اطلع عليه
     */
    public function acknowledgedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }

    /**
     * علاقة: التنبؤ ← تنبيهاته
     */
    public function alerts(): HasMany
    {
        return $this->hasMany(PerformanceAlert::class, 'prediction_id');
    }

    /**
     * نطاق: التنبؤات عالية الخطر فقط
     */
    public function scopeHighRisk($query)
    {
        return $query->whereIn('risk_level', ['high', 'critical']);
    }

    /**
     * نطاق: غير مطّلع عليها
     */
    public function scopeUnacknowledged($query)
    {
        return $query->where('is_acknowledged', false);
    }

    /**
     * الحصول على لون مستوى الخطر
     */
    public function getRiskColorAttribute(): string
    {
        return match ($this->risk_level) {
            'critical' => '#ef4444',
            'high' => '#f59e0b',
            'medium' => '#3b82f6',
            default => '#10b981',
        };
    }

    /**
     * الحصول على أيقونة مستوى الخطر
     */
    public function getRiskIconAttribute(): string
    {
        return match ($this->risk_level) {
            'critical' => 'fa-exclamation-triangle',
            'high' => 'fa-exclamation-circle',
            'medium' => 'fa-info-circle',
            default => 'fa-check-circle',
        };
    }

    /**
     * الحصول على مسمى حالة المتابعة بالعربية
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'under_review' => 'قيد المعالجة',
            'resolved' => 'تمت المعالجة',
            default => 'جديد',
        };
    }

    /**
     * الحصول على لون حالة المتابعة
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'under_review' => '#f59e0b',
            'resolved' => '#10b981',
            default => '#3b82f6',
        };
    }

    /**
     * الحصول على أيقونة حالة المتابعة
     */
    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            'under_review' => 'fa-spinner',
            'resolved' => 'fa-check-double',
            default => 'fa-clock',
        };
    }
}
