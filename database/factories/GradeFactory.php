<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grade>
 */
class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'grade' => fake()->numberBetween(0, 100),
            'max_grade' => 100,
            'exam_type' => fake()->randomElement(['monthly', 'midterm', 'final']),
            'semester' => fake()->randomElement(['1', '2']),
            'academic_year' => date('Y'),
            'recorded_by' => Teacher::factory(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function excellent(): static
    {
        return $this->state(fn (array $attributes) => [
            'grade' => fake()->numberBetween(90, 100),
        ]);
    }

    public function failing(): static
    {
        return $this->state(fn (array $attributes) => [
            'grade' => fake()->numberBetween(0, 49),
        ]);
    }
}
