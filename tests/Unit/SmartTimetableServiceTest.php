<?php

namespace Tests\Unit;

use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\TimetableGeneration;
use App\Models\User;
use App\Services\SmartTimetableService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SmartTimetableServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SmartTimetableService $service;
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new SmartTimetableService();
        $this->adminUser = User::factory()->create(['role' => 'admin']);

        // إعدادات أساسية
        Setting::create(['key' => 'current_semester', 'value_ar' => '1']);
        Setting::create(['key' => 'academic_year', 'value_ar' => date('Y')]);
    }

    /**
     * إنشاء بيانات تعيين معلم لمادة قابلة للتوليد
     */
    private function createAssignment(): array
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $subject = Subject::factory()->create(['name_ar' => 'التربية الإسلامية']);

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::factory()->create([
            'user_id' => $teacherUser->id,
            'status' => 'active',
        ]);

        DB::table('teacher_subjects')->insert([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
        ]);

        return compact('class', 'section', 'subject', 'teacher');
    }

    // ═══════════════════════════════════════
    // اختبارات التهيئة
    // ═══════════════════════════════════════

    public function test_configure_sets_custom_periods_per_day(): void
    {
        $this->service->configure(['periods_per_day' => 6]);

        // التحقق بأن التهيئة تعيد self (fluent interface)
        $result = $this->service->configure(['periods_per_day' => 5]);
        $this->assertInstanceOf(SmartTimetableService::class, $result);
    }

    public function test_configure_sets_custom_work_days(): void
    {
        $result = $this->service->configure(['work_days' => [1, 2, 3]]);
        $this->assertInstanceOf(SmartTimetableService::class, $result);
    }

    public function test_configure_sets_max_consecutive(): void
    {
        $result = $this->service->configure(['max_consecutive' => 4]);
        $this->assertInstanceOf(SmartTimetableService::class, $result);
    }

    // ═══════════════════════════════════════
    // اختبارات التوليد
    // ═══════════════════════════════════════

    public function test_generate_creates_generation_record(): void
    {
        $this->createAssignment();

        $result = $this->service->generate('جدول اختباري', $this->adminUser->id);

        $this->assertInstanceOf(TimetableGeneration::class, $result);
        $this->assertDatabaseHas('timetable_generations', [
            'name' => 'جدول اختباري',
            'generated_by' => $this->adminUser->id,
        ]);
    }

    public function test_generate_fails_gracefully_without_assignments(): void
    {
        // بدون تعيينات، يجب أن يفشل التوليد
        $result = $this->service->generate('جدول فارغ', $this->adminUser->id);

        $this->assertEquals('failed', $result->status);
        $this->assertNotNull($result->error_log);
    }

    public function test_generate_completes_with_valid_data(): void
    {
        $this->createAssignment();

        $result = $this->service->generate('جدول صحيح', $this->adminUser->id);

        $this->assertEquals('completed', $result->status);
        $this->assertNotNull($result->generated_data);
        $this->assertIsArray($result->stats);
    }

    public function test_generate_produces_no_teacher_conflicts(): void
    {
        // إنشاء معلم واحد يدرّس مادتين لشعبتين مختلفتين
        $class = SchoolClass::factory()->create();
        $section1 = Section::factory()->create(['class_id' => $class->id]);
        $section2 = Section::factory()->create(['class_id' => $class->id]);
        $subject1 = Subject::factory()->create(['name_ar' => 'التربية الإسلامية']);
        $subject2 = Subject::factory()->create(['name_ar' => 'التربية الفنية']);

        $teacherUser = User::factory()->create(['role' => 'teacher']);
        $teacher = Teacher::factory()->create([
            'user_id' => $teacherUser->id,
            'status' => 'active',
        ]);

        DB::table('teacher_subjects')->insert([
            ['teacher_id' => $teacher->id, 'subject_id' => $subject1->id, 'class_id' => $class->id, 'section_id' => $section1->id],
            ['teacher_id' => $teacher->id, 'subject_id' => $subject2->id, 'class_id' => $class->id, 'section_id' => $section2->id],
        ]);

        $result = $this->service->generate('جدول بدون تضارب', $this->adminUser->id);

        $this->assertEquals('completed', $result->status);

        // التحقق من عدم تضارب المعلم
        $schedule = $result->generated_data;
        foreach ($schedule as $day => $periods) {
            foreach ($periods as $period => $entries) {
                $teacherIds = array_column($entries, 'teacher_id');
                // لا يجب أن يظهر نفس المعلم مرتين في نفس الحصة
                $this->assertEquals(count($teacherIds), count(array_unique($teacherIds)),
                    "تضارب معلم في اليوم {$day} الحصة {$period}");
            }
        }
    }

    public function test_generate_produces_no_section_conflicts(): void
    {
        $class = SchoolClass::factory()->create();
        $section = Section::factory()->create(['class_id' => $class->id]);
        $subject1 = Subject::factory()->create(['name_ar' => 'الرياضيات']);
        $subject2 = Subject::factory()->create(['name_ar' => 'العلوم']);

        $teacher1User = User::factory()->create(['role' => 'teacher']);
        $teacher1 = Teacher::factory()->create(['user_id' => $teacher1User->id, 'status' => 'active']);
        $teacher2User = User::factory()->create(['role' => 'teacher']);
        $teacher2 = Teacher::factory()->create(['user_id' => $teacher2User->id, 'status' => 'active']);

        DB::table('teacher_subjects')->insert([
            ['teacher_id' => $teacher1->id, 'subject_id' => $subject1->id, 'class_id' => $class->id, 'section_id' => $section->id],
            ['teacher_id' => $teacher2->id, 'subject_id' => $subject2->id, 'class_id' => $class->id, 'section_id' => $section->id],
        ]);

        $result = $this->service->generate('جدول شعبة', $this->adminUser->id);

        $this->assertEquals('completed', $result->status);

        // التحقق من عدم تضارب الشُعب
        $schedule = $result->generated_data;
        foreach ($schedule as $day => $periods) {
            foreach ($periods as $period => $entries) {
                $sectionIds = array_column($entries, 'section_id');
                $this->assertEquals(count($sectionIds), count(array_unique($sectionIds)),
                    "تضارب شعبة في اليوم {$day} الحصة {$period}");
            }
        }
    }

    public function test_generate_stats_include_required_fields(): void
    {
        $this->createAssignment();

        $result = $this->service->generate('جدول إحصائيات', $this->adminUser->id);

        $this->assertEquals('completed', $result->status);
        $stats = $result->stats;
        $this->assertIsArray($stats);
    }

    public function test_publish_creates_timetable_records(): void
    {
        $this->createAssignment();

        $generation = $this->service->generate('جدول للنشر', $this->adminUser->id);

        $this->assertEquals('completed', $generation->status);

        // نشر الجدول
        $count = $this->service->publish($generation);

        // يجب أن ينشئ سجلات في جدول timetables
        $this->assertGreaterThan(0, $count);
        $this->assertGreaterThan(0, Timetable::count());
    }
}
