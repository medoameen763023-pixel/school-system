<?php

namespace Database\Factories;

use App\Models\FeeType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FeeType>
 */
class FeeTypeFactory extends Factory
{
    protected $model = FeeType::class;

    public function definition(): array
    {
        $types = [
            ['رسوم دراسية', 'Tuition Fee'],
            ['رسوم كتب', 'Book Fee'],
            ['رسوم نقل', 'Transport Fee'],
            ['رسوم نشاط', 'Activity Fee'],
            ['رسوم زي مدرسي', 'Uniform Fee'],
        ];

        $type = fake()->randomElement($types);

        return [
            'name_ar' => $type[0],
            'name_en' => $type[1],
            'amount' => fake()->numberBetween(500, 5000),
            'description' => fake()->optional()->sentence(),
            'academic_year' => date('Y'),
        ];
    }
}
