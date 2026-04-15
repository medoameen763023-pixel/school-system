<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\LeaveRequest;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Teacher $teacher;
    protected LeaveRequest $leaveRequest;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $this->teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        $this->leaveRequest = LeaveRequest::create([
            'teacher_id' => $this->teacher->id,
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(5),
            'leave_type' => 'sick',
            'reason' => 'مراجعة طبية',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_view_leave_requests_index(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.leave-requests.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_approve_leave_request(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.leave-requests.approve', $this->leaveRequest), [
                'admin_notes' => 'تمت الموافقة',
            ]);

        $response->assertRedirect();

        $this->leaveRequest->refresh();
        $this->assertEquals('approved', $this->leaveRequest->status);
        $this->assertEquals($this->admin->id, $this->leaveRequest->reviewed_by);
        $this->assertNotNull($this->leaveRequest->reviewed_at);
    }

    public function test_admin_can_reject_leave_request(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.leave-requests.reject', $this->leaveRequest), [
                'admin_notes' => 'لا يوجد بديل متاح',
            ]);

        $response->assertRedirect();

        $this->leaveRequest->refresh();
        $this->assertEquals('rejected', $this->leaveRequest->status);
        $this->assertEquals('لا يوجد بديل متاح', $this->leaveRequest->admin_notes);
    }

    public function test_admin_can_filter_by_status(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.leave-requests.index', ['status' => 'pending']));

        $response->assertStatus(200);
    }

    public function test_approved_request_has_reviewed_at_timestamp(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.leave-requests.approve', $this->leaveRequest));

        $this->leaveRequest->refresh();
        $this->assertNotNull($this->leaveRequest->reviewed_at);
        $this->assertEquals($this->admin->id, $this->leaveRequest->reviewed_by);
    }

    public function test_guest_cannot_access_leave_requests(): void
    {
        $response = $this->get(route('admin.leave-requests.index'));
        $response->assertRedirect(route('login'));
    }
}
