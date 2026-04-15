<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * مصنع الإعلانات - AnnouncementFactory
 * 
 * يستخدم لتوليد إعلانات وهمية لأغراض الاختبار.
 */
class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    public function definition(): array
    {
        return [
            'title_ar' => fake()->unique()->sentence(),
            'title_en' => fake()->unique()->sentence(),
            'content_ar' => fake()->paragraph(),
            'content_en' => fake()->paragraph(),
            // القيم المسموحة حسب قاعدة البيانات: 'all', 'teachers', 'students', 'class'
            'target_audience' => fake()->randomElement(['all', 'teachers', 'students', 'class']),
            'priority' => fake()->randomElement(['normal', 'urgent']),
            'start_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'created_by' => User::factory(),
        ];
    }
}

