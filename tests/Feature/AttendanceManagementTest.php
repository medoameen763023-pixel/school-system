<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceManagementTest extends TestCase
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

    public function test_admin_can_view_attendance_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.attendance.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_record_attendance(): void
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
            ->post(route('admin.attendance.store'), [
                'date' => date('Y-m-d'),
                'attendance' => [
                    $student->id => 'present',
                ],
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('attendances', [
            'attendable_type' => Student::class,
            'attendable_id' => $student->id,
            'date' => date('Y-m-d 00:00:00'),
            'status' => 'present',
        ]);
    }

    public function test_attendance_requires_date_and_data(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.attendance.store'), []);

        $response->assertSessionHasErrors(['date', 'attendance']);
    }

    public function test_guest_cannot_access_attendance(): void
    {
        $response = $this->get(route('admin.attendance.index'));
        $response->assertRedirect(route('login'));
    }
}
