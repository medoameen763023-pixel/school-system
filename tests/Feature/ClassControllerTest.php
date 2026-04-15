<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_classes_list(): void
    {
        SchoolClass::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.classes.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.classes.index');
        $response->assertViewHas('classes');
    }

    public function test_admin_can_store_new_class(): void
    {
        $classData = [
            'name_ar' => 'الصف الأول',
            'name_en' => 'First Grade',
            'level' => 'elementary',
            'grade_level' => 1,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.classes.store'), $classData);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('classes', [
            'name_en' => 'First Grade',
            'grade_level' => 1,
        ]);
    }

    public function test_admin_can_update_class(): void
    {
        $class = SchoolClass::factory()->create([
            'name_en' => 'Old Name',
        ]);

        $updateData = [
            'name_ar' => 'الصف الثاني',
            'name_en' => 'Second Grade',
            'level' => 'elementary',
            'grade_level' => 2,
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.classes.update', $class->id), $updateData);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('classes', [
            'id' => $class->id,
            'name_en' => 'Second Grade',
            'grade_level' => 2,
        ]);
    }

    public function test_admin_can_delete_empty_class(): void
    {
        $class = SchoolClass::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.classes.destroy', $class->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_admin_cannot_delete_class_with_sections(): void
    {
        $class = SchoolClass::factory()->create();
        Section::factory()->create(['class_id' => $class->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.classes.destroy', $class->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
    }

    public function test_admin_cannot_delete_class_with_students(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        Student::factory()->create(['class_id' => $class->id, 'section_id' => $section->id]);

        $response = $this->actingAs($this->admin)->delete(route('admin.classes.destroy', $class->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
    }
}
