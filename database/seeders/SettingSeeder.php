<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'school_name', 'value_ar' => 'مدرسة الشعب', 'value_en' => 'Al-Shaab School'],
            ['key' => 'academic_year', 'value_ar' => '2025-2026', 'value_en' => '2025-2026'],
            ['key' => 'current_semester', 'value_ar' => '1', 'value_en' => '1'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
