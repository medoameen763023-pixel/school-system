<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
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

    public function test_admin_can_view_students_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.students.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_view_create_student_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.students.create'));

        $response->assertStatus(200);
    }

    public function test_admin_can_create_student(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.students.store'), [
                'first_name_ar' => 'أحمد',
                'last_name_ar' => 'محمد',
                'first_name_en' => 'Ahmed',
                'last_name_en' => 'Mohammed',
                'email' => 'ahmed@test.com',
                'username' => 'ahmed_student',
                'password' => 'password123',
                'class_id' => $class->id,
                'section_id' => $section->id,
                'gender' => 'male',
                'date_of_birth' => '2015-01-01',
                'student_id' => 'STD001',
                'parent_name' => 'محمد أحمد',
                'parent_phone' => '0501234567',
            ]);

        $response->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('students', [
            'student_id' => 'STD001',
            'full_name_en' => 'Ahmed Mohammed',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'ahmed@test.com',
            'role' => 'student',
        ]);
    }

    public function test_create_student_requires_valid_data(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.students.store'), []);

        $response->assertSessionHasErrors([
            'first_name_ar',
            'first_name_en',
            'email',
            'username',
            'password',
        ]);
    }

    public function test_non_admin_cannot_create_students(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacher)
            ->get(route('admin.students.create'));

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_student(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.students.destroy', $student));

        $response->assertRedirect();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_guest_cannot_access_students(): void
    {
        $response = $this->get(route('admin.students.index'));

        $response->assertRedirect(route('login'));
    }
}
