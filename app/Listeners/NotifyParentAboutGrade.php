<?php

namespace App\Listeners;

use App\Events\GradeUpdated;
use App\Models\ActivityLog;
use App\Notifications\GradePublishedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * مستمع الأحداث (Listener) - إشعار ولي الأمر بالدرجات
 * يستمع لحدث رصد الدرجات (GradeUpdated)، ليقوم بإرسال إشعارات فورية
 * للطلاب وأولياء أمورهم عبر النظام عن صدور الدرجة للمادة المعنية.
 */
class NotifyParentAboutGrade implements ShouldQueue
{
    public function handle(GradeUpdated $event): void
    {
        $grade = $event->grade;
        $student = $grade->student;

        if (!$student) return;

        // Notify parent accounts
        $parentAccounts = $student->parents;
        foreach ($parentAccounts as $parent) {
            if ($parent->user) {
                $parent->user->notify(new GradePublishedNotification($grade));
            }
        }

        // Notify the student themselves
        if ($student->user) {
            $student->user->notify(new GradePublishedNotification($grade));
        }

        // Log activity
        ActivityLog::create([
            'user_id' => auth()->id() ?? 1,
            'action' => 'grade_published',
            'details' => "Grade published for {$student->full_name_en} in {$grade->subject?->name_en}",
            'target_type' => 'App\Models\Grade',
            'target_id' => $grade->id,
        ]);
    }
}
