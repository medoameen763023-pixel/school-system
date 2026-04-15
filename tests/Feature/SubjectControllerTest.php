<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectControllerTest extends TestCase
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

    public function test_admin_can_view_subjects_list(): void
    {
        Subject::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.subjects.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.subjects.index');
        $response->assertViewHas('subjects');
    }

    public function test_non_admin_cannot_view_subjects_list(): void
    {
        $teacherUser = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacherUser)->get(route('admin.subjects.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_store_new_subject(): void
    {
        $subjectData = [
            'name_ar' => 'فيزياء',
            'name_en' => 'Physics',
            'code' => 'PHY101',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.subjects.store'), $subjectData);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('subjects', [
            'name_en' => 'Physics',
            'code' => 'PHY101',
        ]);
    }

    public function test_admin_can_update_subject(): void
    {
        $subject = Subject::factory()->create([
            'name_en' => 'Old Name',
        ]);

        $updateData = [
            'name_ar' => 'كيمياء',
            'name_en' => 'Chemistry',
            'code' => 'CHE101',
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.subjects.update', $subject->id), $updateData);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('subjects', [
            'id' => $subject->id,
            'name_en' => 'Chemistry',
            'code' => 'CHE101',
        ]);
    }

    public function test_admin_can_delete_subject(): void
    {
        $subject = Subject::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.subjects.destroy', $subject->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }
}
