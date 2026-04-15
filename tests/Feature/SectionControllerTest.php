<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_store_new_section(): void
    {
        $class = SchoolClass::factory()->create();

        $sectionData = [
            'section_name' => 'A',
            'class_id' => $class->id,
            'capacity' => 30,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.sections.store'), $sectionData);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('sections', [
            'section_name' => 'A',
            'class_id' => $class->id,
            'capacity' => 30,
        ]);
    }

    public function test_admin_can_delete_empty_section(): void
    {
        $section = Section::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.sections.destroy', $section->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('sections', ['id' => $section->id]);
    }

    public function test_admin_cannot_delete_section_with_students(): void
    {
        $section = Section::factory()->create();
        Student::factory()->create(['class_id' => $section->class_id, 'section_id' => $section->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.sections.destroy', $section->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('sections', ['id' => $section->id]);
    }
}
