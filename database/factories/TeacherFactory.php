<?php

namespace Database\Factories;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        $firstNameAr = fake('ar_SA')->firstName();
        $lastNameAr = fake('ar_SA')->lastName();
        $firstNameEn = fake()->firstName();
        $lastNameEn = fake()->lastName();

        return [
            'user_id' => User::factory(),
            'employee_id' => 'T' . fake()->unique()->numerify('#####'),
            'full_name_ar' => $firstNameAr . ' ' . $lastNameAr,
            'full_name_en' => $firstNameEn . ' ' . $lastNameEn,
            'phone' => fake()->phoneNumber(),
            'specialization' => fake()->randomElement(['Mathematics', 'Science', 'Arabic', 'English', 'History']),
            'hire_date' => fake()->dateTimeBetween('-10 years', '-1 year'),
            'status' => 'active',
        ];
    }
}
