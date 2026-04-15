<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * اختبار: يمكن للمعلم الوصول إلى لوحة تحكمه ورؤية بياناته.
     */
    public function test_teacher_can_access_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'teacher']);
        Teacher::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('teacher.dashboard');
        $response->assertViewHasAll(['stats', 'announcements']);
    }

    /**
     * اختبار: يمكن للطالب الوصول إلى لوحة تحكمه ورؤية درجاته وواجباته.
     */
    public function test_student_can_access_dashboard(): void
    {
        $schoolClass = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $schoolClass->id]);
        
        $user = User::factory()->create(['role' => 'student']);
        Student::factory()->create([
            'user_id' => $user->id,
            'class_id' => $schoolClass->id,
            'section_id' => $section->id,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('student.dashboard');
        $response->assertViewHasAll(['stats', 'student', 'upcomingHomework', 'availableQuizzes']);
    }

    /**
     * اختبار: يمكن لولي الأمر الوصول إلى لوحة تحكمه واختيار أبنائه.
     */
    public function test_parent_can_access_dashboard(): void
    {
        $parentUser = User::factory()->create(['role' => 'parent']);
        
        $schoolClass = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $schoolClass->id]);

        // إسناد طالب لولي الأمر عبر الجدول الوسيط
        $student = Student::factory()->create([
            'class_id' => $schoolClass->id,
            'section_id' => $section->id,
        ]);
        $parentUser->children()->attach($student->id);

        $response = $this->actingAs($parentUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('parent.dashboard');
        $response->assertViewHasAll(['children', 'attendanceStats', 'recentGrades']);
    }
}
