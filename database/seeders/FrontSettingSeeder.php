<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FrontSetting;

class FrontSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Home/Hero Settings
            ['key' => 'hero_title', 'value' => 'مرحباً بكم في نظام الإدارة المدرسية', 'type' => 'text'],
            ['key' => 'hero_subtitle', 'value' => 'نقدم حلاً متكاملاً ومتميزاً لإدارة العمليات التعليمية والإدارية بكل سهولة واحترافية.', 'type' => 'textarea'],
            ['key' => 'hero_image', 'value' => '', 'type' => 'image'],
            
            // About Settings
            ['key' => 'about_title', 'value' => 'عن نظامنا', 'type' => 'text'],
            ['key' => 'about_text', 'value' => 'نظام إلكتروني متكامل لإدارة المدارس يعتمد على أحدث التقنيات لخدمة الإدارة، المعلمين، الطلاب، وأولياء الأمور.', 'type' => 'textarea'],
            ['key' => 'about_image', 'value' => '', 'type' => 'image'],

            // Features (Stored as JSON)
            ['key' => 'features', 'value' => json_encode([
                [
                    'title' => 'واجهة سهلة',
                    'description' => 'تصميم متجاوب وسهل الاستخدام على أجهزة الكمبيوتر والموبايل.',
                    'icon' => 'fas fa-desktop'
                ],
                [
                    'title' => 'شامل ومتكامل',
                    'description' => 'يغطي الجوانب الأكاديمية والمالية والإدارية تحت سقف واحد.',
                    'icon' => 'fas fa-cubes'
                ],
                [
                    'title' => 'تقارير متقدمة',
                    'description' => 'متابعة حية وأدوات استخراج للتقارير الشاملة بصيغ متعددة.',
                    'icon' => 'fas fa-chart-line'
                ]
            ], JSON_UNESCAPED_UNICODE), 'type' => 'json'],

            // Contact Info
            ['key' => 'contact_email', 'value' => 'info@schoolsystem.com', 'type' => 'text'],
            ['key' => 'contact_phone', 'value' => '+966 123 456 789', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'المملكة العربية السعودية - الرياض', 'type' => 'text'],
            ['key' => 'social_facebook', 'value' => '#', 'type' => 'text'],
            ['key' => 'social_twitter', 'value' => '#', 'type' => 'text'],
            ['key' => 'social_instagram', 'value' => '#', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            FrontSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
