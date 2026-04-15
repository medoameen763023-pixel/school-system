<?php

namespace Database\Factories;

use App\Models\PerformancePrediction;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PerformancePrediction>
 */
class PerformancePredictionFactory extends Factory
{
    protected $model = PerformancePrediction::class;

    public function definition(): array
    {
        $riskScore = fake()->numberBetween(0, 100);

        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'risk_level' => $this->getRiskLevel($riskScore),
            'risk_score' => $riskScore,
            'factors' => [
                'grade_trend' => ['risk' => fake()->numberBetween(0, 100), 'trend' => 'stable'],
                'attendance' => ['risk' => fake()->numberBetween(0, 100), 'attendance_pct' => fake()->numberBetween(50, 100)],
                'behavior' => ['risk' => fake()->numberBetween(0, 50), 'negative_count' => fake()->numberBetween(0, 5)],
                'class_comparison' => ['risk' => fake()->numberBetween(0, 100), 'difference' => fake()->numberBetween(-30, 30)],
            ],
            'prediction_text' => fake()->paragraph(),
            'is_acknowledged' => false,
            'academic_year' => date('Y'),
            'semester' => fake()->randomElement(['1', '2']),
        ];
    }

    private function getRiskLevel(int $score): string
    {
        if ($score >= 76) return 'critical';
        if ($score >= 51) return 'high';
        if ($score >= 26) return 'medium';
        return 'low';
    }

    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => 'critical',
            'risk_score' => fake()->numberBetween(76, 100),
        ]);
    }

    public function highRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => 'high',
            'risk_score' => fake()->numberBetween(51, 75),
        ]);
    }

    public function lowRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => 'low',
            'risk_score' => fake()->numberBetween(0, 25),
        ]);
    }
}
