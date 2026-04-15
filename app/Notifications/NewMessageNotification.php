<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * إشعار رسالة جديدة - NewMessageNotification
 * 
 * يُطلق تلقائياً عند إرسال رسالة داخلية جديدة أو رد على محادثة.
 * يُخزّن في قاعدة البيانات ليظهر في جرس الإشعارات فوراً.
 * 
 * ملاحظة: لا نستخدم ShouldQueue لأن الإشعار يجب أن يظهر فوراً
 * بدون الحاجة لتشغيل Queue Worker.
 */
class NewMessageNotification extends Notification
{
    use Queueable;

    /**
     * إنشاء الإشعار مع بيانات الرسالة والمرسِل.
     * 
     * @param Message $message كائن الرسالة المُرسلة
     * @param string  $senderName اسم المرسِل للعرض
     */
    public function __construct(
        public Message $message,
        public string $senderName = ''
    ) {}

    /**
     * تحديد قنوات الإرسال: قاعدة البيانات فقط (تظهر في جرس الإشعارات).
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * تحويل بيانات الإشعار لتُخزّن في جدول notifications.
     * 
     * مهم: يجب أن تحتوي على مفتاح 'title' أو 'message' لأن كود جرس
     * الإشعارات في الـ Layout يقرأ: n.data?.title || n.data?.message
     */
    public function toArray(object $notifiable): array
    {
        // تحديد ما إذا كانت الرسالة رداً أم رسالة جديدة
        $isReply = $this->message->parent_id !== null;

        // بناء نص العنوان الذي سيظهر في جرس الإشعارات
        $title = $isReply
            ? "💬 رد جديد من {$this->senderName}"
            : "✉️ رسالة جديدة من {$this->senderName}";

        return [
            'type'        => 'new_message',                                    // نوع الإشعار
            'title'       => $title,                                           // العنوان (يقرأه جرس الإشعارات)
            'message'     => mb_substr($this->message->message, 0, 80),        // معاينة النص
            'message_id'  => $this->message->parent_id ?? $this->message->id,  // معرّف المحادثة
            'sender_name' => $this->senderName,                                // اسم المرسِل
            'subject'     => $this->message->subject,                          // عنوان الرسالة
            'link'        => '/messages/' . ($this->message->parent_id ?? $this->message->id),
        ];
    }
}
