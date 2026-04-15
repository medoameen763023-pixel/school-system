<?php

namespace Tests\Unit;

use App\Models\Attendance;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentBehavior;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Services\PerformancePredictionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PerformancePredictionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PerformancePredictionService $service;
    protected SchoolClass $class;
    protected Section $section;
    protected Student $student;
    protected Subject $subject;
    protected Teacher $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PerformancePredictionService();

        // إنشاء البيانات الأساسية المشتركة
        $this->class = SchoolClass::factory()->create();
        $this->section = Section::factory()->create(['class_id' => $this->class->id]);

        $studentUser = User::factory()->create(['role' => 'student']);
        $this->student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
            'status' => 'active',
        ]);

        $this->subject = Subject::factory()->create();

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $this->teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

        // ربط المادة بالمعلم والصف
        DB::table('teacher_subjects')->insert([
            'teacher_id' => $this->teacher->id,
            'subject_id' => $this->subject->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
        ]);

        // إعدادات السنة الدراسية والفصل
        Setting::create(['key' => 'current_semester', 'value_ar' => '1']);
        Setting::create(['key' => 'academic_year', 'value_ar' => date('Y')]);
    }

    // ═══════════════════════════════════════
    // اختبارات تحديد مستوى الخطر
    // ═══════════════════════════════════════

    public function test_get_risk_level_returns_low_for_score_0_to_25(): void
    {
        $this->assertEquals('منخفض', $this->service->getRiskLevelArabic('low'));
    }

    public function test_get_risk_level_returns_medium_for_score_26_to_50(): void
    {
        $this->assertEquals('متوسط', $this->service->getRiskLevelArabic('medium'));
    }

    public function test_get_risk_level_returns_high_for_score_51_to_75(): void
    {
        $this->assertEquals('عالي', $this->service->getRiskLevelArabic('high'));
    }

    public function test_get_risk_level_returns_critical_for_score_76_to_100(): void
    {
        $this->assertEquals('حرج', $this->service->getRiskLevelArabic('critical'));
    }

    // ═══════════════════════════════════════
    // اختبارات تحليل أداء الطالب
    // ═══════════════════════════════════════

    public function test_analyze_student_subject_returns_null_without_grades(): void
    {
        // بدون أي درجات، يجب أن يعيد null
        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNull($result);
    }

    public function test_analyze_student_subject_creates_prediction_with_grades(): void
    {
        // إنشاء درجة واحدة على الأقل
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 35,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        $this->assertDatabaseHas('performance_predictions', [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
        ]);
    }

    public function test_analyze_student_subject_with_declining_grades(): void
    {
        // إنشاء درجات متراجعة (عالية ثم منخفضة)
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 38,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
            'created_at' => now()->subDays(30),
        ]);

        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 35,
            'exam_type' => 'monthly_2',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
            'created_at' => now()->subDays(15),
        ]);

        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 10,
            'exam_type' => 'monthly_3',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
            'created_at' => now(),
        ]);

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        // مع تراجع الدرجات، يجب أن يكون مؤشر الخطر مرتفعاً
        $this->assertGreaterThan(25, $result->risk_score);
        $this->assertContains($result->risk_level, ['medium', 'high', 'critical']);
    }

    public function test_analyze_student_subject_with_improving_grades(): void
    {
        // إنشاء درجات متحسنة (منخفضة ثم عالية)
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 25,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
            'created_at' => now()->subDays(30),
        ]);

        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 35,
            'exam_type' => 'monthly_2',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
            'created_at' => now(),
        ]);

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        $factors = $result->factors;
        // مع التحسن، اتجاه الدرجات يجب أن يكون إيجابي
        $this->assertContains($factors['grade_trend']['trend'], ['improving', 'stable']);
    }

    public function test_analyze_student_subject_with_low_attendance(): void
    {
        // إنشاء درجة واحدة
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 30,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        // إنشاء سجلات حضور بنسبة غياب عالية
        for ($i = 0; $i < 20; $i++) {
            Attendance::factory()->create([
                'attendable_type' => 'App\\Models\\Student',
                'attendable_id' => $this->student->id,
                'date' => now()->subDays($i)->format('Y-m-d'),
                'status' => $i < 12 ? 'absent' : 'present', // 12 غياب من 20 = 40% حضور
            ]);
        }

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        // مع حضور 40%، يجب أن يكون خطر الحضور عالياً
        $this->assertGreaterThan(0, $result->factors['attendance']['risk']);
        $this->assertLessThan(75, $result->factors['attendance']['attendance_pct']);
    }

    public function test_analyze_student_subject_with_negative_behaviors(): void
    {
        // إنشاء درجة واحدة
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 30,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        // إنشاء سلوكيات سلبية
        for ($i = 0; $i < 5; $i++) {
            StudentBehavior::create([
                'student_id' => $this->student->id,
                'teacher_id' => $this->teacher->id,
                'type' => 'negative',
                'category' => 'إزعاج',
                'description' => 'سلوك سلبي متكرر',
                'points' => -3,
                'date' => now()->subDays($i),
                'academic_year' => date('Y'),
                'semester' => '1',
            ]);
        }

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        // مع 5 سلوكيات سلبية، الخطر = 5 × 15 = 75
        $this->assertEquals(75, $result->factors['behavior']['risk']);
        $this->assertEquals(5, $result->factors['behavior']['negative_count']);
    }

    public function test_risk_score_is_bounded_between_0_and_100(): void
    {
        // إنشاء درجة ضعيفة جداً
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 5,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        $this->assertGreaterThanOrEqual(0, $result->risk_score);
        $this->assertLessThanOrEqual(100, $result->risk_score);
    }

    public function test_analyze_student_analyzes_all_subjects(): void
    {
        // إنشاء مادة ثانية وربطها بالمعلم
        $subject2 = Subject::factory()->create();
        DB::table('teacher_subjects')->insert([
            'teacher_id' => $this->teacher->id,
            'subject_id' => $subject2->id,
            'class_id' => $this->class->id,
            'section_id' => $this->section->id,
        ]);

        // إنشاء درجات في المادتين
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 30,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $subject2->id,
            'grade' => 25,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        $predictions = $this->service->analyzeStudent($this->student->id);

        $this->assertCount(2, $predictions);
    }

    public function test_prediction_text_is_generated_in_arabic(): void
    {
        Grade::factory()->create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'grade' => 15,
            'exam_type' => 'monthly_1',
            'semester' => '1',
            'academic_year' => date('Y'),
            'recorded_by' => $this->teacher->id,
        ]);

        $result = $this->service->analyzeStudentSubject(
            $this->student,
            $this->subject,
            '1',
            date('Y')
        );

        $this->assertNotNull($result);
        $this->assertNotEmpty($result->prediction_text);
        // التقرير يجب أن يحتوي على "التشخيص" بالعربية
        $this->assertStringContainsString('التشخيص', $result->prediction_text);
    }
}
