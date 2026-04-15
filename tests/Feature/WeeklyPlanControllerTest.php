<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WeeklyPlan;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeeklyPlanControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Teacher $teacher;
    protected WeeklyPlan $plan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $this->teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $subject = Subject::factory()->create();

        $this->plan = WeeklyPlan::create([
            'teacher_id' => $this->teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
            'week_start' => now()->startOfWeek(),
            'week_end' => now()->endOfWeek(),
            'objectives' => 'أهداف الأسبوع التعليمية',
            'plan_details' => 'تفاصيل الخطة الأسبوعية',
            'status' => 'submitted',
        ]);
    }

    public function test_admin_can_view_weekly_plans_index(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.weekly-plans.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_view_weekly_plan_details(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.weekly-plans.show', $this->plan));

        $response->assertStatus(200);
    }

    public function test_admin_can_approve_weekly_plan(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.weekly-plans.approve', $this->plan));

        $response->assertRedirect();

        $this->plan->refresh();
        $this->assertEquals('approved', $this->plan->status);
    }

    public function test_admin_can_reject_weekly_plan(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.weekly-plans.reject', $this->plan));

        $response->assertRedirect();

        $this->plan->refresh();
        $this->assertEquals('draft', $this->plan->status);
    }

    public function test_admin_can_filter_plans_by_status(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.weekly-plans.index', ['status' => 'submitted']));

        $response->assertStatus(200);
    }

    public function test_admin_can_filter_plans_by_teacher(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.weekly-plans.index', ['teacher_id' => $this->teacher->id]));

        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_weekly_plans(): void
    {
        $response = $this->get(route('admin.weekly-plans.index'));
        $response->assertRedirect(route('login'));
    }
}
