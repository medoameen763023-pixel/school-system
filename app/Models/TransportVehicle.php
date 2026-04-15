<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * نموذج مركبة النقل - TransportVehicle Model
 * 
 * يمثل مركبة نقل (باص/حافلة) مع بيانات السائق.
 * كل مركبة تتبع خط نقل واحداً.
 * 
 * الجدول: transport_vehicles
 */
class TransportVehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number', // رقم لوحة المركبة
        'capacity',     // السعة (عدد المقاعد)
        'driver_name',  // اسم السائق
        'driver_phone', // هاتف السائق
        'route_id',     // معرّف خط النقل
    ];

    /** علاقة: المركبة ← خط النقل (كثير لواحد). */
    public function route()
    {
        return $this->belongsTo(TransportRoute::class, 'route_id');
    }

    /** علاقة: المركبة ← الطلاب المشتركين فيها (واحد لكثير). */
    public function subscribers()
    {
        return $this->hasMany(TransportSubscriber::class, 'vehicle_id');
    }
}
