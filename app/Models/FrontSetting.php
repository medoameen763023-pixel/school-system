<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * نموذج إعدادات الواجهة الأمامية - FrontSetting Model
 * 
 * يخزّن إعدادات الصفحة الرئيسية العامة (الشعار، ألوان الموقع، النصوص الترحيبية...).
 * يدعم حقول JSON ويستخدم التخزين المؤقت (Cache).
 * 
 * الجدول: front_settings
 */
class FrontSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',   // مفتاح الإعداد (مثل: hero_title, logo, primary_color)
        'value', // القيمة (نص، مسار ملف، أو JSON)
        'type',  // نوع القيمة: text, image, json, color
    ];

    /**
     * جلب قيمة إعداد واجهة محدد بالمفتاح مع التخزين المؤقت لمدة 10 دقائق.
     */
    public static function getValue($key, $default = null)
    {
        return Cache::remember("front_setting_{$key}", 600, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * جلب جميع إعدادات الواجهة كمجموعة مفهرسة بالمفتاح مع التخزين المؤقت.
     */
    public static function getAllCached()
    {
        return Cache::remember('all_front_settings', 600, function () {
            return self::all()->keyBy('key');
        });
    }

    /**
     * خاصية محسوبة: فك ترميز القيم JSON تلقائياً.
     * إذا كان نوع الإعداد JSON، يتم تحويله لمصفوفة PHP.
     */
    public function getDecodedValueAttribute()
    {
        if ($this->type === 'json' && !empty($this->value)) {
            return json_decode($this->value, true) ?? [];
        }
        return $this->value;
    }

    /**
     * مسح التخزين المؤقت تلقائياً عند التحديث أو الحذف.
     */
    protected static function booted(): void
    {
        static::saved(function ($setting) {
            Cache::forget("front_setting_{$setting->key}");
            Cache::forget('all_front_settings');
        });

        static::deleted(function ($setting) {
            Cache::forget("front_setting_{$setting->key}");
            Cache::forget('all_front_settings');
        });
    }
}
