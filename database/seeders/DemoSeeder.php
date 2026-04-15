<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentAccount;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Homework;
use App\Models\Quiz;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Academic Structure
        $class = SchoolClass::firstOrCreate(
            ['name_en' => 'Grade 1'],
            ['name_ar' => 'الصفوف الأول', 'grade_level' => 1]
        );

        $section = Section::firstOrCreate(
            ['name' => 'A', 'class_id' => $class->id],
            ['capacity' => 30]
        );

        $subject = Subject::firstOrCreate(
            ['code' => 'MATH101'],
            ['name_en' => 'Mathematics', 'name_ar' => 'الرياضيات']
        );

        // 2. Create Teacher
        $teacherUser = User::firstOrCreate(
            ['username' => 'teacher'],
            [
                'name' => 'أحمد المعلم',
                'full_name_ar' => 'أحمد المعلم',
                'full_name_en' => 'Ahmed Teacher',
                'email' => 'teacher@school.local',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'status' => 'active',
            ]
        );
        $teacherUser->assignRole('teacher');

        $teacher = Teacher::firstOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'specialization' => 'Math',
                'hire_date' => now(),
            ]
        );

        // Assign teacher to subject/class/section
        DB::table('teacher_subjects')->updateOrInsert([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        // 3. Create Student
        $studentUser = User::firstOrCreate(
            ['username' => 'student'],
            [
                'name' => 'علي الطالب',
                'full_name_ar' => 'علي الطالب',
                'full_name_en' => 'Ali Student',
                'email' => 'student@school.local',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'status' => 'active',
            ]
        );
        $studentUser->assignRole('student');

        $student = Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'student_id' => 'STU001',
                'full_name_ar' => 'علي الطالب',
                'full_name_en' => 'Ali Student',
                'class_id' => $class->id,
                'section_id' => $section->id,
                'date_of_birth' => '2015-01-01',
                'gender' => 'male',
                'status' => 'active',
            ]
        );

        // 4. Create Parent
        $parentUser = User::firstOrCreate(
            ['username' => 'parent'],
            [
                'name' => 'محمد الأب',
                'full_name_ar' => 'محمد الأب',
                'full_name_en' => 'Mohammed Parent',
                'email' => 'parent@school.local',
                'password' => Hash::make('password123'),
                'role' => 'parent',
                'status' => 'active',
            ]
        );
        $parentUser->assignRole('parent');

        ParentAccount::firstOrCreate(
            ['user_id' => $parentUser->id, 'student_id' => $student->id],
            ['relationship' => 'Father']
        );

        // 5. Create some dummy data for dashboard
        // Homework
        Homework::firstOrCreate(
            ['title' => 'Math Homework 1'],
            [
                'subject_id' => $subject->id,
                'class_id' => $class->id,
                'section_id' => $section->id,
                'teacher_id' => $teacher->id,
                'description' => 'Solve page 10 to 12',
                'due_date' => now()->addDays(2),
                'status' => 'active',
            ]
        );

        // Quiz
        Quiz::firstOrCreate(
            ['title' => 'Math Quiz 1'],
            [
                'subject_id' => $subject->id,
                'class_id' => $class->id,
                'section_id' => $section->id,
                'teacher_id' => $teacher->id,
                'quiz_date' => now()->addDays(5),
                'start_time' => '10:00:00',
                'end_time' => '11:00:00',
                'duration_minutes' => 60,
                'total_marks' => 20,
                'status' => 'active',
            ]
        );
    }
}
