<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'attendable_type' => 'App\\Models\\Student',
            'attendable_id' => Student::factory(),
            'date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['present', 'absent', 'late', 'excused']),
        ];
    }

    public function present(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'present']);
    }

    public function absent(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'absent']);
    }

    public function late(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'late']);
    }
}
