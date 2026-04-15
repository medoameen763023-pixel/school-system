<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج اشتراك النقل - TransportSubscriber Model
 * 
 * يربط طالباً بخط نقل ومركبة محددة.
 * يحدد نوع الاشتراك (ذهاب فقط أو ذهاب وإياب).
 * 
 * الجدول: transport_subscribers
 */
class TransportSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',        // معرّف الطالب المشترك
        'route_id',          // معرّف خط النقل
        'vehicle_id',        // معرّف المركبة المخصصة
        'subscription_type', // نوع الاشتراك: two_way (ذهاب وإياب), one_way (ذهاب فقط)
    ];

    /** علاقة: الاشتراك ← الطالب (كثير لواحد). */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /** علاقة: الاشتراك ← خط النقل (كثير لواحد). */
    public function route()
    {
        return $this->belongsTo(TransportRoute::class, 'route_id');
    }

    /** علاقة: الاشتراك ← المركبة (كثير لواحد). */
    public function vehicle()
    {
        return $this->belongsTo(TransportVehicle::class, 'vehicle_id');
    }

    /**
     * خاصية محسوبة: عرض نوع الاشتراك بنص مقروء ومترجم.
     * يحوّل 'two_way' إلى "ذهاب وإياب" و 'one_way' إلى "ذهاب فقط".
     */
    public function getSubscriptionTypeLabelAttribute()
    {
        return match ($this->subscription_type) {
            'two_way' => __('Two-way (Round Trip)'),
            'one_way' => __('One-way'),
            default => $this->subscription_type,
        };
    }
}
