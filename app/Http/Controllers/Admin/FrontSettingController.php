<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FrontSetting;
use Illuminate\Http\Request;

/**
 * متحكم إعدادات واجهة الموقع (البوابة الخارجية) - FrontSettingController
 * 
 * يتعامل مع الصفحات العامة خارج لوحة التحكم (الرئيسية، من نحن، ميزات المدرسة).
 * يتيح تعديل النصوص، رفع وتهيئة الصور الرئيسية للموقع العام (Hero & About).
 */
class FrontSettingController extends Controller
{
    /**
     * عرض شاشة ضبط واجهة الموقع (نصوص الـ Landing Page ومزايا المدرسة).
     */
    public function index()
    {
        $settings = FrontSetting::all()->keyBy('key');
        
        // فك تشفير الميزات إذا وجدت
        $features = isset($settings['features']) ? json_decode($settings['features']->value, true) : [];
        if (!is_array($features)) $features = [];

        return view('admin.front_settings.index', compact('settings', 'features'));
    }

    /**
     * حفظ وتطبيق الإعدادات الجديدة المتعلقة بواجهة الموقع، بما في ذلك حفظ صور المظاهر.
     */
    public function store(Request $request)
    {
        $request->validate([
            'settings' => 'nullable|array',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'features' => 'nullable|array',
        ]);

        try {
            // 1. التعامل مع الحقول العادية المتنقلة (نصوص / نصوص كبيرة).
            if ($request->has('settings')) {
                foreach ($request->settings as $key => $value) {
                    FrontSetting::updateOrCreate(
                        ['key' => $key],
                        ['value' => $value ?? '', 'type' => 'string']
                    );
                }
            }

            // 2. معالجة وتخزين صورة الهيرو (Hero Image - الغلاف الرئيسي أعلى الموقع)
            // نأخذ النسخة الجديدة نحذف القديمة من مجلد uploads/front
            if ($request->hasFile('hero_image')) {
                $file = $request->file('hero_image');
                $filename = 'hero_' . time() . '.' . $file->getClientOriginalExtension();
                
                // التأكد من وجود المجلد
                $uploadDir = public_path('uploads/front');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // حذف الصورة القديمة إذا وجدت
                $oldSetting = FrontSetting::where('key', 'hero_image')->first();
                if ($oldSetting && $oldSetting->value) {
                    $oldPath = public_path($oldSetting->value);
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                
                // نقل الملف إلى public/uploads/front/
                $file->move($uploadDir, $filename);
                $imageUrl = 'uploads/front/' . $filename;
                
                FrontSetting::updateOrCreate(
                    ['key' => 'hero_image'],
                    ['value' => $imageUrl, 'type' => 'image']
                );
            }

            // 3. معالجة وتخزين صورة قسم "عنا" المدرسية (About Us Image)
            // تحذف القديمة وتضع الجديدة بملف public/uploads/front/
            if ($request->hasFile('about_image')) {
                $file = $request->file('about_image');
                $filename = 'about_' . time() . '.' . $file->getClientOriginalExtension();
                
                $uploadDir = public_path('uploads/front');
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $oldSetting = FrontSetting::where('key', 'about_image')->first();
                if ($oldSetting && $oldSetting->value) {
                    $oldPath = public_path($oldSetting->value);
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                
                $file->move($uploadDir, $filename);
                $imageUrl = 'uploads/front/' . $filename;
                
                FrontSetting::updateOrCreate(
                    ['key' => 'about_image'],
                    ['value' => $imageUrl, 'type' => 'image']
                );
            }

            // 4. معالجة وحفظ قائمة مزايا المدرسة (يتم حفظها مجمعة بتنسيق JSON Text)
            if ($request->has('features')) {
                $cleanFeatures = array_values($request->features);
                FrontSetting::updateOrCreate(
                    ['key' => 'features'],
                    ['value' => json_encode($cleanFeatures, JSON_UNESCAPED_UNICODE), 'type' => 'json']
                );
            }

            return redirect()->back()->with('success', 'تم حفظ إعدادات الموقع بنجاح');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage())->withInput();
        }
    }
}
