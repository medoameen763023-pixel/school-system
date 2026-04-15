<?php

namespace App\Notifications;

use App\Models\Grade;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * إشعار نشر درجة - GradePublishedNotification
 * لا نستخدم ShouldQueue لأن الإشعار يجب أن يظهر فوراً.
 */
class GradePublishedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Grade $grade
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $student = $this->grade->student;
        $subject = $this->grade->subject;
        $percentage = $this->grade->max_grade > 0
            ? round(($this->grade->grade / $this->grade->max_grade) * 100, 1)
            : 0;

        return (new MailMessage)
            ->subject(__('Grade Published'))
            ->greeting(__('Hello') . ' ' . ($notifiable->full_name_ar ?? $notifiable->name))
            ->line(__('A new grade has been published:'))
            ->line(__('Student') . ': ' . ($student->full_name_ar ?? ''))
            ->line(__('Subject') . ': ' . ($subject->name_ar ?? ''))
            ->line(__('Grade') . ': ' . $this->grade->grade . '/' . $this->grade->max_grade . " ({$percentage}%)")
            ->line(__('Exam Type') . ': ' . __($this->grade->exam_type))
            ->action(__('View Grades'), url('/dashboard'))
            ->line(__('Thank you for using our school system!'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'grade_published',
            'title' => "📊 درجة جديدة: {$this->grade->subject?->name_ar} - {$this->grade->grade}/{$this->grade->max_grade}",
            'message' => "درجة جديدة: {$this->grade->subject?->name_ar} - {$this->grade->grade}/{$this->grade->max_grade}",
            'grade_id' => $this->grade->id,
            'student_id' => $this->grade->student_id,
            'subject_id' => $this->grade->subject_id,
            'grade' => $this->grade->grade,
            'max_grade' => $this->grade->max_grade,
            'exam_type' => $this->grade->exam_type,
        ];
    }
}
