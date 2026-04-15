<?php

namespace App\Observers;

use App\Events\AttendanceRecorded;
use App\Models\Attendance;

class AttendanceObserver
{
    public function created(Attendance $attendance): void
    {
        // Fire event that triggers parent notification for absence/late
        if (in_array($attendance->status, ['absent', 'late'])) {
            event(new AttendanceRecorded($attendance));
        }
    }

    public function updated(Attendance $attendance): void
    {
        // Fire event if status changed to absent or late
        if ($attendance->isDirty('status') && in_array($attendance->status, ['absent', 'late'])) {
            event(new AttendanceRecorded($attendance));
        }
    }
}
