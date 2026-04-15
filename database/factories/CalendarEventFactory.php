<?php

namespace Database\Factories;

use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * مصنع التقويم المدرسي - CalendarEventFactory
 * 
 * يستخدم لتوليد أحداث وهمية لأغراض الاختبار.
 */
class CalendarEventFactory extends Factory
{
    protected $model = CalendarEvent::class;

    public function definition(): array
    {
        return [
            'title_ar' => fake()->sentence(3),
            'title_en' => fake()->sentence(3),
            'start_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('+1 month', '+2 months')->format('Y-m-d'),
            'type' => fake()->randomElement(['holiday', 'exam', 'event', 'meeting']),
            'color' => fake()->hexColor(),
            'description_ar' => fake()->optional()->paragraph(),
            'description_en' => fake()->optional()->paragraph(),
            'created_by' => User::factory(),
        ];
    }
}
