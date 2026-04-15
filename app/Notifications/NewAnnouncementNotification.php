<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * إشعار إعلان جديد - NewAnnouncementNotification
 * 
 * يُطلق تلقائياً عند نشر إعلان مدرسي جديد.
 * يُرسل لجميع المستخدمين المستهدفين بناءً على فئة الإعلان.
 * 
 * ملاحظة: لا نستخدم ShouldQueue لأن الإشعار يجب أن يظهر فوراً
 * بدون الحاجة لتشغيل Queue Worker.
 */
class NewAnnouncementNotification extends Notification
{
    use Queueable;

    /**
     * إنشاء الإشعار مع كائن الإعلان.
     * 
     * @param Announcement $announcement الإعلان الجديد المنشور
     */
    public function __construct(
        public Announcement $announcement
    ) {}

    /**
     * تحديد قنوات الإرسال: قاعدة البيانات فقط (جرس الإشعارات).
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * تحويل بيانات الإشعار للتخزين في قاعدة البيانات.
     * 
     * مهم: يجب أن تحتوي على مفتاح 'title' أو 'message' لأن كود جرس
     * الإشعارات في الـ Layout يقرأ: n.data?.title || n.data?.message
     */
    public function toArray(object $notifiable): array
    {
        // أيقونة الأولوية
        $icon = match($this->announcement->priority ?? 'normal') {
            'urgent'    => '🔴',
            'important' => '🟡',
            default     => '📢',
        };

        return [
            'type'            => 'new_announcement',
            'title'           => "{$icon} إعلان: {$this->announcement->title_ar}",    // يقرأه جرس الإشعارات
            'message'         => $this->announcement->content_ar ?? '',                 // نص مختصر
            'announcement_id' => $this->announcement->id,
            'priority'        => $this->announcement->priority,
            'link'            => '/dashboard',
        ];
    }
}
