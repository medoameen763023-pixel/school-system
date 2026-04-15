<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    /**
     * إعداد بيئة الاختبار:
     * إنشاء مستخدم بصلاحية مسؤول (Admin) لتنفيذ العمليات.
     */
    protected function setUp(): void
    {
        parent::setUp();
        // Create an admin user for authentication
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    /**
     * اختبار: يمكن للمسؤول عرض قائمة الإعلانات بنجاح.
     */
    public function test_admin_can_view_announcements_index(): void
    {
        Announcement::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.announcements.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.announcements.index');
        $response->assertViewHas('announcements');
    }

    /**
     * اختبار: لا يمكن لغير المسؤول (مثل المعلم) عرض قائمة الإعلانات.
     */
    public function test_non_admin_cannot_view_announcements_index(): void
    {
        $teacherUser = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacherUser)->get(route('admin.announcements.index'));

        $response->assertStatus(403);
    }

    /**
     * اختبار: يمكن للمسؤول عرض نموذج إنشاء إعلان جديد.
     */
    public function test_admin_can_view_create_announcement_form(): void
    {
        SchoolClass::factory()->count(2)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.announcements.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.announcements.create');
        $response->assertViewHas('classes');
    }

    /**
     * اختبار: يمكن للمسؤول إضافة تعميم جديد موجه للجميع.
     */
    public function test_admin_can_store_new_announcement_for_all(): void
    {
        $announcementData = [
            'title_ar' => 'إعلان جديد',
            'title_en' => 'New Announcement',
            'content_ar' => 'تفاصيل الإعلان بالعربية',
            'content_en' => 'Announcement details in English',
            'target_audience' => 'all',
            'priority' => 'normal',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(2)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.announcements.store'), $announcementData);

        $response->assertRedirect(route('admin.announcements.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('announcements', [
            'title_en' => 'New Announcement',
            'target_audience' => 'all',
        ]);
    }

    /**
     * اختبار: يمكن للمسؤول إضافة تعميم جديد موجه لصف دراسي محدد.
     */
    public function test_admin_can_store_new_announcement_for_specific_class(): void
    {
        $schoolClass = SchoolClass::factory()->create();

        $announcementData = [
            'title_ar' => 'إعلان للصف',
            'title_en' => 'Class Announcement',
            'content_ar' => 'تفاصيل الإعلان بالعربية',
            'content_en' => 'Announcement details in English',
            'target_audience' => 'class',
            'class_id' => $schoolClass->id,
            'priority' => 'urgent',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(2)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.announcements.store'), $announcementData);

        $response->assertRedirect(route('admin.announcements.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('announcements', [
            'title_en' => 'Class Announcement',
            'target_audience' => 'class',
            'class_id' => $schoolClass->id,
        ]);
    }

    /**
     * اختبار: يفشل الحفظ إذا كان تاريخ الانتهاء يسبق تاريخ البدء.
     */
    public function test_store_fails_if_end_date_is_before_start_date(): void
    {
        $announcementData = [
            'title_ar' => 'إعلان جديد',
            'title_en' => 'New Announcement',
            'content_ar' => 'تفاصيل الإعلان بالعربية',
            'content_en' => 'Announcement details in English',
            'target_audience' => 'all',
            'priority' => 'normal',
            'start_date' => now()->addDays(2)->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'), // End date is before start date
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.announcements.store'), $announcementData);

        $response->assertSessionHasErrors(['end_date']);
    }

    /**
     * اختبار: يمكن للمسؤول حذف الإعلان بنجاح.
     */
    public function test_admin_can_delete_announcement(): void
    {
        $announcement = Announcement::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.announcements.destroy', $announcement->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }
}
