<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * نموذج الإعدادات - Setting Model
 * 
 * يخزّن إعدادات النظام كأزواج مفتاح/قيمة (مثل: اسم المدرسة، السنة الدراسية).
 * يدعم التعدد اللغوي (قيمة عربية + إنجليزية) ويستخدم التخزين المؤقت (Cache).
 * يتم مسح الكاش تلقائياً عند تحديث أي إعداد.
 * 
 * الجدول: settings
 */
class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',      // مفتاح الإعداد (مثل: school_name, academic_year, phone)
        'value_ar', // القيمة بالعربية
        'value_en', // القيمة بالإنجليزية
    ];

    /**
     * جلب قيمة إعداد محدد بالمفتاح مع التخزين المؤقت لمدة 10 دقائق.
     * 
     * @param string $key مفتاح الإعداد
     * @param string $lang اللغة المطلوبة (ar أو en)
     * @param mixed $default القيمة الافتراضية إذا لم يُوجد
     */
    public static function getValue(string $key, string $lang = 'ar', $default = null)
    {
        return Cache::remember("setting_{$key}_{$lang}", 600, function () use ($key, $lang, $default) {
            $setting = self::where('key', $key)->first();
            if (!$setting) return $default;
            $column = "value_{$lang}";
            return $setting->{$column} ?? $default;
        });
    }

    /**
     * جلب جميع الإعدادات كمصفوفة مُجمّعة بالمفتاح مع التخزين المؤقت.
     * يُستخدم لعرض صفحة الإعدادات الكاملة.
     */
    public static function getAllCached(): array
    {
        return Cache::remember('all_settings', 600, function () {
            return self::all()->mapWithKeys(function ($setting) {
                return [$setting->key => [
                    'ar' => $setting->value_ar,
                    'en' => $setting->value_en,
                ]];
            })->toArray();
        });
    }

    /**
     * مسح التخزين المؤقت تلقائياً عند حفظ أو حذف أي إعداد.
     * يضمن أن التغييرات تظهر فوراً للمستخدمين.
     */
    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('all_settings');
            Cache::flush();
        });

        static::deleted(function () {
            Cache::forget('all_settings');
        });
    }
}
