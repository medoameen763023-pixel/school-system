<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_grades_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.grades.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_save_grades(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $subject = Subject::factory()->create();
        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.grades.store'), [
                'class_id' => $class->id,
                'section_id' => $section->id,
                'subject_id' => $subject->id,
                'exam_type' => 'monthly_1',
                'semester' => '1',
                'grades' => [
                    $student->id => 15,
                ],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $this->assertDatabaseHas('grades', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'grade' => 15,
        ]);
    }

    public function test_grade_validation_rejects_invalid_scores(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.grades.store'), [
                'subject_id' => '',
                'exam_type' => '',
                'semester' => '',
                'grades' => [],
            ]);

        $response->assertSessionHasErrors(['subject_id', 'exam_type', 'semester', 'grades']);
    }

    public function test_guest_cannot_access_grades(): void
    {
        $response = $this->get(route('admin.grades.index'));
        $response->assertRedirect(route('login'));
    }
}
