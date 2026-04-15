<?php

namespace App\Listeners;

use App\Events\AttendanceRecorded;
use App\Models\ActivityLog;
use App\Notifications\AttendanceAlertNotification;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * مستمع الأحداث (Listener) - إشعار ولي الأمر بالغياب أو التأخير
 * يستمع لحدث تسجيل الحضور (AttendanceRecorded)، وإذا كان الطالب غائباً أو متأخراً،
 * يقوم بإرسال إشعار داخل النظام وتنبيه عبر الواتس آب لولي الأمر.
 */
class NotifyParentAboutAttendance implements ShouldQueue
{
    public function handle(AttendanceRecorded $event): void
    {
        $attendance = $event->attendance;

        // Only notify on absence or late
        if (!in_array($attendance->status, ['absent', 'late'])) {
            return;
        }

        $student = $attendance->student;
        if (!$student) return;

        // Notify parent accounts linked to this student (in-app + email)
        $parentAccounts = $student->parents;
        foreach ($parentAccounts as $parent) {
            if ($parent->user) {
                $parent->user->notify(new AttendanceAlertNotification($attendance));
            }
        }

        // Send WhatsApp to parent phone
        try {
            $whatsapp = app(WhatsAppService::class);
            $parentPhone = $student->parent_phone;
            if ($parentPhone && $whatsapp->isEnabled()) {
                $whatsapp->sendAttendanceAlert(
                    $parentPhone,
                    $student->full_name_ar,
                    $attendance->status,
                    $attendance->date
                );
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('WhatsApp attendance alert failed: ' . $e->getMessage());
        }

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'attendance_alert_sent',
            'details' => "Attendance alert sent for student {$student->full_name_en} - Status: {$attendance->status}",
            'target_type' => 'App\Models\Attendance',
            'target_id' => $attendance->id,
        ]);
    }
}

