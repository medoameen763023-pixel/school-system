<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $genders = ['male', 'female'];
        $firstNameAr = fake('ar_SA')->firstName();
        $lastNameAr = fake('ar_SA')->lastName();
        $firstNameEn = fake()->firstName();
        $lastNameEn = fake()->lastName();

        return [
            'user_id' => User::factory(),
            'student_id' => 'STD' . fake()->unique()->numerify('#####'),
            'full_name_ar' => $firstNameAr . ' ' . $lastNameAr,
            'full_name_en' => $firstNameEn . ' ' . $lastNameEn,
            'class_id' => SchoolClass::factory(),
            'section_id' => Section::factory(),
            'date_of_birth' => fake()->dateTimeBetween('-18 years', '-6 years'),
            'gender' => fake()->randomElement($genders),
            'parent_name' => fake('ar_SA')->name(),
            'parent_phone' => fake()->phoneNumber(),
            'address' => fake('ar_SA')->address(),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
