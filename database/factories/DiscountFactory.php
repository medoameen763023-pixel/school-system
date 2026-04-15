<?php

namespace Database\Factories;

use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Discount>
 */
class DiscountFactory extends Factory
{
    protected $model = Discount::class;

    public function definition(): array
    {
        return [
            'name_ar' => fake()->randomElement(['خصم أخوة', 'خصم تفوق', 'خصم موظفين', 'خصم خاص']),
            'name_en' => fake()->randomElement(['Sibling Discount', 'Excellence Discount', 'Staff Discount', 'Special Discount']),
            'type' => fake()->randomElement(['percentage', 'fixed']),
            'value' => fake()->numberBetween(5, 50),
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function percentage(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'percentage',
            'value' => fake()->numberBetween(5, 50),
        ]);
    }

    public function fixed(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'fixed',
            'value' => fake()->numberBetween(100, 1000),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}
