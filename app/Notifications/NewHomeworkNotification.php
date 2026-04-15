<?php

namespace App\Notifications;

use App\Models\Homework;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * إشعار واجب منزلي جديد - NewHomeworkNotification
 * 
 * يُطلق عند إضافة واجب منزلي جديد لصف/شعبة.
 * لا نستخدم ShouldQueue لأن الإشعار يجب أن يظهر فوراً.
 */
class NewHomeworkNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Homework $homework
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $locale = app()->getLocale();
        $className = $this->homework->schoolClass?->{'name_' . $locale} ?? '';
        $subjectName = $this->homework->subject?->{'name_' . $locale} ?? '';

        return (new MailMessage)
            ->subject(__('New Homework Assigned'))
            ->greeting(__('Hello') . ' ' . ($notifiable->full_name_ar ?? $notifiable->name))
            ->line(__('A new homework has been assigned:'))
            ->line("**{$this->homework->title}** - {$subjectName}")
            ->line(__('Class') . ': ' . $className)
            ->line(__('Due Date') . ': ' . $this->homework->due_date->format('Y-m-d'))
            ->action(__('View Homework'), url('/dashboard'))
            ->line(__('Thank you for using our school system!'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_homework',
            'title' => "📝 واجب جديد: {$this->homework->title}",
            'message' => "واجب جديد: {$this->homework->title}",
            'homework_id' => $this->homework->id,
            'subject_id' => $this->homework->subject_id,
            'due_date' => $this->homework->due_date->toDateString(),
        ];
    }
}
