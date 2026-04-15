<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\User;
use App\Models\ParentAccount;

class ComprehensiveSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ar_SA');
        $fakerEn = Faker::create('en_US');

        // 1. Create Classes and Sections
        $classes = [
            ['ar' => 'الصف الأول', 'en' => 'Grade 1', 'level' => 1],
            ['ar' => 'الصف الثاني', 'en' => 'Grade 2', 'level' => 2],
            ['ar' => 'الصف الثالث', 'en' => 'Grade 3', 'level' => 3],
            ['ar' => 'الصف الرابع', 'en' => 'Grade 4', 'level' => 4],
            ['ar' => 'الصف الخامس', 'en' => 'Grade 5', 'level' => 5],
            ['ar' => 'الصف السادس', 'en' => 'Grade 6', 'level' => 6],
        ];

        $createdClasses = [];
        foreach ($classes as $classData) {
            $class = SchoolClass::firstOrCreate(
                ['name_en' => $classData['en']],
                ['name_ar' => $classData['ar'], 'grade_level' => $classData['level']]
            );
            $createdClasses[] = $class;

            foreach (['A', 'B'] as $sectionName) {
                Section::firstOrCreate(
                    ['class_id' => $class->id, 'section_name' => $sectionName],
                    ['capacity' => 30]
                );
            }
        }

        // 2. Create Subjects
        $subjects = [
            ['code' => 'MATH', 'ar' => 'الرياضيات', 'en' => 'Mathematics'],
            ['code' => 'SCI', 'ar' => 'العلوم', 'en' => 'Science'],
            ['code' => 'ARAB', 'ar' => 'اللغة العربية', 'en' => 'Arabic Language'],
            ['code' => 'ENG', 'ar' => 'اللغة الانجليزية', 'en' => 'English Language'],
            ['code' => 'ISL', 'ar' => 'التربية الإسلامية', 'en' => 'Islamic Studies'],
            ['code' => 'HIST', 'ar' => 'التاريخ', 'en' => 'History'],
            ['code' => 'COMP', 'ar' => 'الحاسب الآلي', 'en' => 'Computer Science'],
        ];

        $createdSubjects = [];
        foreach ($subjects as $sub) {
            $createdSubjects[] = Subject::firstOrCreate(
                ['code' => $sub['code']],
                ['name_ar' => $sub['ar'], 'name_en' => $sub['en']]
            );
        }

        // 3. Create Teachers
        $teachers = [];
        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrCreate(
                ['username' => 'teacher' . $i],
                [
                    'name' => $faker->name,
                    'full_name_ar' => $faker->name,
                    'full_name_en' => $fakerEn->name,
                    'email' => 'teacher' . $i . '@school.local',
                    'password' => Hash::make('12345678'),
                    'role' => 'teacher',
                    'status' => 'active'
                ]
            );
            if(!$user->hasRole('teacher')) $user->assignRole('teacher');

            $teacher = Teacher::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_id' => 'EMP' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'full_name_ar' => $user->full_name_ar,
                    'full_name_en' => $user->full_name_en,
                    'specialization' => $faker->randomElement(['Math', 'Science', 'Arabic', 'English']),
                    'phone' => $faker->phoneNumber,
                    'hire_date' => $faker->date('Y-m-d', 'now')
                ]
            );
            $teachers[] = $teacher;

            // Assign subjects & classes
            for ($k = 0; $k < 3; $k++) { 
                $randomSubject = $createdSubjects[array_rand($createdSubjects)];
                $randomClass = $createdClasses[array_rand($createdClasses)];
                $randomSection = $randomClass->sections()->inRandomOrder()->first();

                if($randomSection) {
                    DB::table('teacher_subjects')->updateOrInsert([
                        'teacher_id' => $teacher->id,
                        'subject_id' => $randomSubject->id,
                        'class_id' => $randomClass->id,
                        'section_id' => $randomSection->id,
                    ]);
                }
            }
        }

        // 4. Create Parents & Students
        $sections = Section::all();
        
        for ($p = 1; $p <= 20; $p++) { 
            $parentUser = User::firstOrCreate(
                ['username' => 'parent' . $p],
                [
                    'name' => $faker->name,
                    'full_name_ar' => $faker->name,
                    'full_name_en' => $fakerEn->name,
                    'email' => 'parent' . $p . '@school.local',
                    'password' => Hash::make('12345678'),
                    'role' => 'parent',
                    'status' => 'active'
                ]
            );
            if(!$parentUser->hasRole('parent')) $parentUser->assignRole('parent');

            $numChildren = rand(1, 3);
            for ($c = 0; $c < $numChildren; $c++) {
                $randomSection = $sections->random();
                
                $studentUser = User::firstOrCreate(
                    ['username' => 'st' . $p . $c],
                    [
                        'name' => $faker->firstName . ' ' . $parentUser->name,
                        'full_name_ar' => $faker->firstName . ' ' . $parentUser->full_name_ar,
                        'full_name_en' => $fakerEn->firstName . ' ' . $parentUser->full_name_en,
                        'email' => 'student' . $p . $c . '@school.local',
                        'password' => Hash::make('12345678'),
                        'role' => 'student',
                        'status' => 'active'
                    ]
                );
                if(!$studentUser->hasRole('student')) $studentUser->assignRole('student');

                $student = Student::firstOrCreate(
                    ['user_id' => $studentUser->id],
                    [
                        'student_id' => 'ST2026' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                        'full_name_ar' => $studentUser->full_name_ar,
                        'full_name_en' => $studentUser->full_name_en,
                        'parent_name' => $parentUser->name,
                        'parent_phone' => $faker->phoneNumber,
                        'class_id' => $randomSection->class_id,
                        'section_id' => $randomSection->id,
                        'date_of_birth' => $faker->date('Y-m-d', '-6 years'),
                        'gender' => $faker->randomElement(['male', 'female']),
                        'status' => 'active'
                    ]
                );

                $parentAccount = ParentAccount::firstOrCreate(
                    ['user_id' => $parentUser->id],
                    [
                        'full_name' => $parentUser->name,
                        'phone' => $faker->phoneNumber
                    ]
                );

                DB::table('parent_students')->updateOrInsert([
                    'parent_id' => $parentAccount->id,
                    'student_id' => $student->id
                ], []);
            }
        }

        echo "Seeding completed: Classes, Sections, Subjects, Teachers, Parents, and Students.\n";
    }
}
