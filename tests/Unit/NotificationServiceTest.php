<?php

namespace Tests\Unit;

use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\SchoolNotification;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected NotificationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new NotificationService();
    }

    // ═══════════════════════════════════════
    // اختبارات sendToUser
    // ═══════════════════════════════════════

    public function test_send_to_user_creates_school_notification(): void
    {
        $user = User::factory()->create();

        $this->service->sendToUser(
            $user,
            'إشعار اختباري',
            'هذا نص إشعار اختباري',
            'info',
            '/test-link'
        );

        $this->assertDatabaseHas('school_notifications', [
            'user_id' => $user->id,
            'title' => 'إشعار اختباري',
            'message' => 'هذا نص إشعار اختباري',
            'type' => 'info',
            'link' => '/test-link',
            'is_read' => false,
        ]);
    }

    public function test_send_to_user_with_warning_type(): void
    {
        $user = User::factory()->create();

        $this->service->sendToUser($user, 'تنبيه', 'نص التنبيه', 'warning');

        $this->assertDatabaseHas('school_notifications', [
            'user_id' => $user->id,
            'type' => 'warning',
        ]);
    }

    public function test_send_to_user_with_success_type(): void
    {
        $user = User::factory()->create();

        $this->service->sendToUser($user, 'نجاح', 'تم بنجاح', 'success');

        $this->assertDatabaseHas('school_notifications', [
            'user_id' => $user->id,
            'type' => 'success',
        ]);
    }

    public function test_send_to_user_with_danger_type(): void
    {
        $user = User::factory()->create();

        $this->service->sendToUser($user, 'خطر', 'إشعار خطير', 'danger');

        $this->assertDatabaseHas('school_notifications', [
            'user_id' => $user->id,
            'type' => 'danger',
        ]);
    }

    public function test_send_to_user_without_link(): void
    {
        $user = User::factory()->create();

        $this->service->sendToUser($user, 'بدون رابط', 'نص بدون رابط');

        $this->assertDatabaseHas('school_notifications', [
            'user_id' => $user->id,
            'link' => null,
        ]);
    }

    // ═══════════════════════════════════════
    // اختبارات الإشعارات
    // ═══════════════════════════════════════

    public function test_notify_new_announcement_targets_teachers(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $teacher1 = User::factory()->create(['role' => 'teacher']);
        $teacher2 = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $announcement = Announcement::create([
            'title_ar' => 'إعلان للمعلمين',
            'title_en' => 'Teachers Announcement',
            'content_ar' => 'إعلان اختباري',
            'content_en' => 'Test announcement',
            'target_audience' => 'teachers',
            'created_by' => $admin->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ]);

        $this->service->notifyNewAnnouncement($announcement);

        // يتم إرسال الإشعار فقط للمعلمين
        Notification::assertSentTo($teacher1, \App\Notifications\NewAnnouncementNotification::class);
        Notification::assertSentTo($teacher2, \App\Notifications\NewAnnouncementNotification::class);
        Notification::assertNotSentTo($student, \App\Notifications\NewAnnouncementNotification::class);
    }

    public function test_notify_new_announcement_targets_students(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $announcement = Announcement::create([
            'title_ar' => 'إعلان للطلاب',
            'title_en' => 'Students Announcement',
            'content_ar' => 'إعلان اختباري',
            'content_en' => 'Test announcement',
            'target_audience' => 'students',
            'created_by' => $admin->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ]);

        $this->service->notifyNewAnnouncement($announcement);

        Notification::assertSentTo($student, \App\Notifications\NewAnnouncementNotification::class);
        Notification::assertNotSentTo($teacher, \App\Notifications\NewAnnouncementNotification::class);
    }

    public function test_notify_new_announcement_targets_all(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);

        $announcement = Announcement::create([
            'title_ar' => 'إعلان للجميع',
            'title_en' => 'All Announcement',
            'content_ar' => 'إعلان اختباري',
            'content_en' => 'Test announcement',
            'target_audience' => 'all',
            'created_by' => $admin->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ]);

        $this->service->notifyNewAnnouncement($announcement);

        // يتم إرسال للجميع ما عدا مُنشئ الإعلان
        Notification::assertSentTo($teacher, \App\Notifications\NewAnnouncementNotification::class);
        Notification::assertSentTo($student, \App\Notifications\NewAnnouncementNotification::class);
        Notification::assertNotSentTo($admin, \App\Notifications\NewAnnouncementNotification::class);
    }

    // ═══════════════════════════════════════
    // اختبارات getUnreadCount و markAllAsRead
    // ═══════════════════════════════════════

    private function createTestAnnouncement(string $titleAr, User $creator): Announcement
    {
        return Announcement::create([
            'title_ar' => $titleAr,
            'title_en' => 'Test',
            'content_ar' => 'نص',
            'content_en' => 'Text',
            'target_audience' => 'all',
            'created_by' => $creator->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
        ]);
    }

    public function test_get_unread_count_returns_correct_number(): void
    {
        $user = User::factory()->create();

        // إنشاء 3 إشعارات غير مقروءة (عبر نظام Laravel)
        for ($i = 1; $i <= 3; $i++) {
            $announcement = $this->createTestAnnouncement("إعلان {$i}", $user);
            $user->notify(new \App\Notifications\NewAnnouncementNotification($announcement));
        }

        $count = $this->service->getUnreadCount($user);

        $this->assertEquals(3, $count);
    }

    public function test_mark_all_as_read_marks_notifications(): void
    {
        $user = User::factory()->create();

        // إنشاء إشعار
        $announcement = $this->createTestAnnouncement('إعلان', $user);
        $user->notify(new \App\Notifications\NewAnnouncementNotification($announcement));

        $this->assertEquals(1, $this->service->getUnreadCount($user->fresh()));

        $this->service->markAllAsRead($user->fresh());

        $this->assertEquals(0, $this->service->getUnreadCount($user->fresh()));
    }

    public function test_get_user_notifications_returns_limited_results(): void
    {
        $user = User::factory()->create();

        // إنشاء 5 إشعارات
        for ($i = 1; $i <= 5; $i++) {
            $announcement = $this->createTestAnnouncement("إعلان {$i}", $user);
            $user->notify(new \App\Notifications\NewAnnouncementNotification($announcement));
        }

        $notifications = $this->service->getUserNotifications($user, 3);

        $this->assertCount(3, $notifications);
    }
}
