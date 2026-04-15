<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        $subjects = [
            ['الرياضيات', 'Mathematics'],
            ['العلوم', 'Science'],
            ['اللغة العربية', 'Arabic'],
            ['اللغة الإنجليزية', 'English'],
            ['الدراسات الاجتماعية', 'Social Studies'],
            ['التربية الإسلامية', 'Islamic Education'],
        ];

        $subject = fake()->randomElement($subjects);

        return [
            'name_ar' => $subject[0],
            'name_en' => $subject[1],
            'code' => strtoupper(substr($subject[1], 0, 3)) . '-' . fake()->unique()->numberBetween(100, 999),
        ];
    }
}
