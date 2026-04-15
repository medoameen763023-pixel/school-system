<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج خط النقل - TransportRoute Model
 * 
 * يمثل خط نقل مدرسي (مسار محدد بمحطات معينة).
 * كل خط يحتوي على عدة مركبات وعدة مشتركين.
 * 
 * الجدول: transport_routes
 */
class TransportRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',        // اسم خط النقل (مثل: خط المدينة الشرقي)
        'cost',        // تكلفة الاشتراك الشهرية
        'description', // وصف المسار والمحطات
    ];

    /** علاقة: الخط ← المركبات العاملة عليه (واحد لكثير). */
    public function vehicles()
    {
        return $this->hasMany(TransportVehicle::class, 'route_id');
    }

    /** علاقة: الخط ← الطلاب المشتركين (واحد لكثير). */
    public function subscribers()
    {
        return $this->hasMany(TransportSubscriber::class, 'route_id');
    }
}
