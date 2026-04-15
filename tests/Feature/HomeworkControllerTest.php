<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Homework;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeworkControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected SchoolClass $class;
    protected Section $section;
    protected Subject $subject;
    protected Teacher $teacher;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->class = SchoolClass::factory()->create();
        $this->section = Section::factory()->create(['class_id' => $this->class->id]);
        $this->subject = Subject::factory()->create();

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $this->teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);
    }

    public function test_admin_can_view_homework_index(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.homework.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_view_create_homework_form(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.homework.create'));

        $response->assertStatus(200);
    }

    public function test_admin_can_store_new_homework(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.homework.store'), [
                'title' => 'واجب الرياضيات',
                'description' => 'حل التمارين من صفحة 20 إلى 25',
                'class_id' => $this->class->id,
                'section_id' => $this->section->id,
                'subject_id' => $this->subject->id,
                'due_date' => now()->addDays(7)->format('Y-m-d'),
            ]);

        $response->assertRedirect(route('admin.homework.index'));

        $this->assertDatabaseHas('homework', [
            'title' => 'واجب الرياضيات',
            'class_id' => $this->class->id,
        ]);
    }

    public function test_store_homework_requires_valid_data(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.homework.store'), []);

        $response->assertSessionHasErrors(['title', 'class_id', 'subject_id', 'due_date']);
    }

    public function test_admin_can_delete_homework(): void
    {
        $homework = Homework::create([
            'title' => 'واجب للحذف',
            'description' => 'اختبار',
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'due_date' => now()->addDays(3),
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.homework.destroy', $homework));

        $response->assertRedirect();
        $this->assertDatabaseMissing('homework', ['id' => $homework->id]);
    }

    public function test_non_admin_cannot_view_homework(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)
            ->get(route('admin.homework.index'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_homework(): void
    {
        $response = $this->get(route('admin.homework.index'));

        $response->assertRedirect(route('login'));
    }
}
