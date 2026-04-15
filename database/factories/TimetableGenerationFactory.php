<?php

namespace Database\Factories;

use App\Models\TimetableGeneration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimetableGeneration>
 */
class TimetableGenerationFactory extends Factory
{
    protected $model = TimetableGeneration::class;

    public function definition(): array
    {
        return [
            'name' => 'جدول ' . fake()->word(),
            'semester' => fake()->randomElement(['1', '2']),
            'academic_year' => date('Y'),
            'status' => 'completed',
            'config' => [],
            'stats' => [],
            'generated_data' => [],
            'generated_by' => User::factory(),
        ];
    }

    public function generating(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'generating']);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'error_log' => 'خطأ في التوليد',
        ]);
    }
}
