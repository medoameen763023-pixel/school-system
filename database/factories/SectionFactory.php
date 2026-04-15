<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Section>
 */
class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        $sections = ['أ', 'ب', 'ج', 'د'];
        $sectionsEn = ['A', 'B', 'C', 'D'];
        $index = fake()->numberBetween(0, count($sections) - 1);

        return [
            'class_id' => SchoolClass::factory(),
            'section_name' => $sectionsEn[$index],
            'capacity' => fake()->numberBetween(20, 35),
        ];
    }
}
