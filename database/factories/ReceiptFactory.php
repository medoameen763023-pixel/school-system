<?php

namespace Database\Factories;

use App\Models\Receipt;
use App\Models\Student;
use App\Models\FeeInvoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Receipt>
 */
class ReceiptFactory extends Factory
{
    protected $model = Receipt::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'fee_invoice_id' => FeeInvoice::factory(),
            'amount' => fake()->numberBetween(100, 2000),
            'receipt_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'description' => fake()->optional()->sentence(),
            'academic_year' => date('Y'),
        ];
    }
}
