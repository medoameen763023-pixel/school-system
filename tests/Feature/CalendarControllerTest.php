<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarControllerTest extends TestCase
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
     * اختبار: يمكن للمسؤول عرض قائمة الفعاليات بنجاح.
     */
    public function test_admin_can_view_calendar_events_index(): void
    {
        CalendarEvent::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.calendar.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.calendar.index');
        $response->assertViewHas('events');
    }

    /**
     * اختبار: لا يمكن لغير المسؤول (مثل المعلم) عرض قائمة الفعاليات.
     */
    public function test_non_admin_cannot_view_calendar_events_index(): void
    {
        $teacherUser = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacherUser)->get(route('admin.calendar.index'));

        $response->assertStatus(403);
    }

    /**
     * اختبار: يمكن للمسؤول عرض نموذج التخطيط لفعالية جديدة.
     */
    public function test_admin_can_view_create_event_form(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.calendar.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.calendar.create');
    }

    /**
     * اختبار: يمكن للمسؤول حفظ فعالية جديدة في التقويم.
     */
    public function test_admin_can_store_new_event(): void
    {
        $eventData = [
            'title_ar' => 'عطلة رسمية',
            'title_en' => 'Official Holiday',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(2)->format('Y-m-d'),
            'type' => 'holiday',
            'color' => '#ff0000',
            'description_ar' => 'وصف الحدث',
            'description_en' => 'Event description',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.calendar.store'), $eventData);

        $response->assertRedirect(route('admin.calendar.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('calendar_events', [
            'title_en' => 'Official Holiday',
            'type' => 'holiday',
            'created_by' => $this->admin->id,
        ]);
    }

    /**
     * اختبار: يفشل الحفظ إذا كان تاريخ الانتهاء يسبق تاريخ البدء.
     */
    public function test_store_fails_if_end_date_is_before_start_date(): void
    {
        $eventData = [
            'title_ar' => 'حدث غير صالح',
            'title_en' => 'Invalid Event',
            'start_date' => now()->addDays(2)->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'), // End date is before start date
            'type' => 'event',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.calendar.store'), $eventData);

        $response->assertSessionHasErrors(['end_date']);
    }

    /**
     * اختبار: يمكن للمسؤول حذف فعالية من التقويم.
     */
    public function test_admin_can_delete_calendar_event(): void
    {
        $event = CalendarEvent::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.calendar.destroy', $event->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }
}
