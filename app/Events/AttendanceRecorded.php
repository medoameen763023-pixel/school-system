<?php

namespace App\Events;

use App\Models\Attendance;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * حدث (Event) - تسجيل الحضور
 * ينطلق هذا الحدث عند تسجيل أو تحديث حالة حضور غياب الطالب أو المعلم.
 * يمكن الاستماع لهذا الحدث لإرسال إشعارات لأولياء الأمور أو تحديث الإحصائيات.
 */
class AttendanceRecorded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Attendance $attendance
    ) {}
}
