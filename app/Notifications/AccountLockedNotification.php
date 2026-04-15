<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * إشعار قفل الحساب - AccountLockedNotification
 *
 * يُرسل تلقائياً عبر البريد الإلكتروني عند قفل حساب المستخدم
 * بعد تجاوز عدد محاولات تسجيل الدخول الفاشلة المسموحة (5 محاولات).
 *
 * يخبر المستخدم:
 * - أن حسابه تم قفله مؤقتاً
 * - مدة القفل (15 دقيقة)
 * - عنوان IP الذي حاول الدخول منه
 * - ماذا يفعل إذا لم يكن هو من حاول الدخول
 */
class AccountLockedNotification extends Notification
{
    use Queueable;

    /**
     * عنوان IP الذي تمت محاولة الدخول منه.
     */
    protected string $ipAddress;

    /**
     * إنشاء إشعار جديد.
     *
     * @param string $ipAddress عنوان IP المحاولة
     */
    public function __construct(string $ipAddress)
    {
        $this->ipAddress = $ipAddress;
    }

    /**
     * تحديد قنوات الإرسال — البريد الإلكتروني فقط.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * بناء رسالة البريد الإلكتروني.
     * تحتوي على تفاصيل القفل وتعليمات الأمان.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⚠️ ' . __('Your account has been locked'))
            ->greeting(__('Hello') . ' ' . ($notifiable->name ?? ''))
            ->line(__('Your account has been temporarily locked due to multiple failed login attempts.'))
            ->line(__('Lock duration: 15 minutes'))
            ->line(__('IP Address') . ': ' . $this->ipAddress)
            ->line(__('If this was not you, please change your password immediately after the lock expires.'))
            ->action(__('Login'), url('/login'))
            ->line(__('If you did not attempt to log in, please contact the administrator.'));
    }
}
