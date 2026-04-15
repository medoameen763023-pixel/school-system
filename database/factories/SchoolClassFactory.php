<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition(): array
    {
        $levels = ['الأول', 'الثاني', 'الثالث', 'الرابع', 'الخامس', 'السادس'];
        $levelsEn = ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth'];
        $index = fake()->numberBetween(0, count($levels) - 1);

        return [
            'name_ar' => 'الصف ' . $levels[$index],
            'name_en' => $levelsEn[$index] . ' Grade',
            'level' => $index + 1,
        ];
    }
}
