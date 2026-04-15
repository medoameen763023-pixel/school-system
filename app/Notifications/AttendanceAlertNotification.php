<?php

namespace App\Notifications;

use App\Models\Attendance;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * إشعار تنبيه حضور - AttendanceAlertNotification
 * لا نستخدم ShouldQueue لأن الإشعار يجب أن يظهر فوراً.
 */
class AttendanceAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Attendance $attendance
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $student = $this->attendance->student;
        $statusAr = match($this->attendance->status) {
            'absent' => 'غائب',
            'late' => 'متأخر',
            default => $this->attendance->status,
        };

        return (new MailMessage)
            ->subject(__('Attendance Alert'))
            ->greeting(__('Hello') . ' ' . ($notifiable->full_name_ar ?? $notifiable->name))
            ->line(__('Attendance update for your child:'))
            ->line(__('Student') . ': ' . ($student->full_name_ar ?? ''))
            ->line(__('Date') . ': ' . $this->attendance->date)
            ->line(__('Status') . ': ' . $statusAr)
            ->action(__('View Details'), url('/dashboard'))
            ->line(__('Thank you for using our school system!'));
    }

    public function toArray(object $notifiable): array
    {
        $student = $this->attendance->student;

        return [
            'type' => 'attendance_alert',
            'title' => "⚠️ تنبيه حضور: {$student?->full_name_ar} - " . match($this->attendance->status) { 'absent' => 'غائب', 'late' => 'متأخر', default => $this->attendance->status },
            'message' => "تنبيه حضور: {$student?->full_name_ar} - {$this->attendance->status}",
            'attendance_id' => $this->attendance->id,
            'student_id' => $this->attendance->student_id,
            'student_name' => $student?->full_name_ar,
            'status' => $this->attendance->status,
            'date' => $this->attendance->date,
        ];
    }
}
