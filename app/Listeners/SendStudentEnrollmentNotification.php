<?php

namespace App\Listeners;

use App\Events\StudentEnrolled;
use App\Models\ActivityLog;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * مستمع الأحداث (Listener) - إشعار تسجيل طالب جديد
 * يتم تشغيله بعد قبول أو إضافة طالب في النظام، ويقوم حالياً بتسجيل الحدث
 * في سجل النشاطات (ActivityLog) ويمكن تطويره لإرسال بريد إلكتروني ترحيبي.
 */
class SendStudentEnrollmentNotification implements ShouldQueue
{
    public function handle(StudentEnrolled $event): void
    {
        $student = $event->student;

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'student_enrolled',
            'details' => "Student {$student->full_name_en} (ID: {$student->student_id}) enrolled",
            'target_type' => 'App\Models\Student',
            'target_id' => $student->id,
        ]);
    }
}
