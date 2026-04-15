<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TeacherControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        // Create an admin user for authentication
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_view_teachers_list(): void
    {
        Teacher::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.teachers.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.teachers.index');
        $response->assertViewHas('teachers');
    }

    public function test_non_admin_cannot_view_teachers_list(): void
    {
        $teacherUser = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacherUser)->get(route('admin.teachers.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_view_create_teacher_form(): void
    {
        Subject::factory()->count(2)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.teachers.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.teachers.create');
        $response->assertViewHas('subjects');
    }

    public function test_admin_can_store_new_teacher(): void
    {
        $subject = Subject::factory()->create();
        $schoolClass = \App\Models\SchoolClass::factory()->create();
        $section = \App\Models\Section::factory()->create(['class_id' => $schoolClass->id]);

        $teacherData = [
            'first_name_ar' => 'أحمد',
            'last_name_ar' => 'علي',
            'first_name_en' => 'Ahmed',
            'last_name_en' => 'Ali',
            'email' => 'ahmed.teacher@test.com',
            'username' => 'ahmed.ali',
            'password' => 'password123',
            'phone' => '0501234567',
            'specialization' => 'Mathematics',
            'hire_date' => now()->format('Y-m-d'),
            // teacher_subjects pivot needs class_id and section_id
            'subjects' => [
                $subject->id => ['class_id' => $schoolClass->id, 'section_id' => $section->id]
            ],
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.teachers.store'), $teacherData);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.teachers.index'));
        $response->assertSessionHas('success');

        // Verify User was created
        $this->assertDatabaseHas('users', [
            'email' => 'ahmed.teacher@test.com',
            'username' => 'ahmed.ali',
            'role' => 'teacher',
        ]);

        $user = User::where('email', 'ahmed.teacher@test.com')->first();

        // Verify Teacher was created
        $this->assertDatabaseHas('teachers', [
            'user_id' => $user->id,
            'phone' => '0501234567',
            'specialization' => 'Mathematics',
        ]);

        // Verify Subject relation
        $teacher = Teacher::where('user_id', $user->id)->first();
        $this->assertTrue($teacher->subjects->contains($subject->id));
    }

    public function test_admin_can_view_edit_teacher_form(): void
    {
        $teacher = Teacher::factory()->create();
        $subject = Subject::factory()->create();
        $schoolClass = \App\Models\SchoolClass::factory()->create();
        $section = \App\Models\Section::factory()->create(['class_id' => $schoolClass->id]);
        
        $teacher->subjects()->attach($subject->id, ['class_id' => $schoolClass->id, 'section_id' => $section->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.teachers.edit', $teacher->id));

        $response->assertStatus(200);
        $response->assertViewIs('admin.teachers.edit');
        $response->assertViewHas('teacher');
        $response->assertViewHas('subjects');
        $response->assertViewHas('teacherSubjects');
    }

    public function test_admin_can_update_teacher(): void
    {
        $teacher = Teacher::factory()->create();
        $user = $teacher->user;
        $newSubject = Subject::factory()->create();
        $schoolClass = \App\Models\SchoolClass::factory()->create();
        $section = \App\Models\Section::factory()->create(['class_id' => $schoolClass->id]);

        $updateData = [
            'first_name_ar' => 'محمد',
            'last_name_ar' => 'معدل',
            'first_name_en' => 'Mohammed',
            'last_name_en' => 'Updated',
            'email' => 'updated.email@test.com',
            'username' => 'updated.username',
            'phone' => '0599999999',
            'specialization' => 'Physics',
            'subjects' => [
                $newSubject->id => ['class_id' => $schoolClass->id, 'section_id' => $section->id]
            ],
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.teachers.update', $teacher->id), $updateData);

        $response->assertRedirect(route('admin.teachers.index'));
        $response->assertSessionHas('success');

        // Verify User was updated
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'updated.email@test.com',
        ]);

        // Verify Teacher was updated
        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'phone' => '0599999999',
            'specialization' => 'Physics',
        ]);

        // Verify Subject relation updated
        $this->assertTrue($teacher->fresh()->subjects->contains($newSubject->id));
    }

    public function test_admin_can_delete_teacher(): void
    {
        $teacher = Teacher::factory()->create();
        $user = $teacher->user;

        $response = $this->actingAs($this->admin)->delete(route('admin.teachers.destroy', $teacher->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify User and Teacher were deleted
        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
