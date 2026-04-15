<?php

namespace Database\Factories;

use App\Models\FeeInvoice;
use App\Models\Student;
use App\Models\FeeType;
use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FeeInvoice>
 */
class FeeInvoiceFactory extends Factory
{
    protected $model = FeeInvoice::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'fee_type_id' => FeeType::factory(),
            'amount' => fake()->numberBetween(500, 5000),
            'invoice_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'description' => fake()->optional()->sentence(),
            'status' => 'unpaid',
            'academic_year' => date('Y'),
            'discount_id' => null,
            'discount_amount' => 0,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'paid']);
    }

    public function partial(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'partial']);
    }

    public function withDiscount(): static
    {
        return $this->state(fn (array $attributes) => [
            'discount_id' => Discount::factory(),
            'discount_amount' => fake()->numberBetween(50, 200),
        ]);
    }
}
