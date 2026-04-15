<?php

namespace Tests\Unit;

use App\Services\GradeService;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected GradeService $gradeService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->gradeService = new GradeService();
    }

    public function test_calculate_average_returns_correct_value(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        // Create grades: 80 and 90
        Grade::factory()->create([
            'student_id' => $student->id,
            'grade' => 80,
            'max_grade' => 100,
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $teacher->id,
        ]);

        Grade::factory()->create([
            'student_id' => $student->id,
            'grade' => 90,
            'max_grade' => 100,
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $teacher->id,
        ]);

        $average = $this->gradeService->calculateAverage($student, '1');

        $this->assertEquals(85.0, $average);
    }

    public function test_calculate_average_returns_zero_for_no_grades(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        $average = $this->gradeService->calculateAverage($student, '1');

        $this->assertEquals(0, $average);
    }
}
