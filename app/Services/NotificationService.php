<?php

namespace App\Services;

use App\Models\User;
use App\Models\Student;
use App\Models\Announcement;
use App\Models\Message;
use App\Notifications\NewHomeworkNotification;
use App\Notifications\AttendanceAlertNotification;
use App\Notifications\GradePublishedNotification;
use App\Notifications\NewMessageNotification;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

/**
 * خدمة الإشعارات المركزية - NotificationService
 * 
 * تُوحّد عمليات إرسال الإشعارات من مكان واحد لتسهيل الصيانة.
 * تدعم الإشعارات الداخلية (جرس الإشعارات) وإشعارات واتساب المصاحبة.
 */
class NotificationService
{
    /**
     * إشعار طلاب صف/شعبة بواجب منزلي جديد.
     * يُرسل لكل طالب في الشعبة المحددة إشعاراً داخلياً.
     */
    public function notifyClassAboutHomework($homework): void
    {
        $students = Student::where('class_id', $homework->class_id)
            ->where('section_id', $homework->section_id)
            ->with('user')
            ->get();

        $users = $students->pluck('user')->filter();

        Notification::send($users, new NewHomeworkNotification($homework));
    }

    /**
     * إرسال إشعار داخلي عند استلام رسالة جديدة.
     * يُطلق إشعاراً يظهر في جرس المستلم فوراً.
     * 
     * @param Message $message الرسالة المُرسلة
     * @param User    $receiver المستلم
     * @param string  $senderName اسم المرسِل
     */
    public function notifyNewMessage(Message $message, User $receiver, string $senderName): void
    {
        try {
            $receiver->notify(new NewMessageNotification($message, $senderName));
        } catch (\Exception $e) {
            Log::error('خطأ في إرسال إشعار رسالة جديدة: ' . $e->getMessage());
        }
    }

    /**
     * إرسال إشعارات عند نشر إعلان جديد.
     * يُحدد المستلمين بناءً على الفئة المستهدفة للإعلان.
     * 
     * @param Announcement $announcement الإعلان المنشور
     */
    public function notifyNewAnnouncement(Announcement $announcement): void
    {
        try {
            // تحديد المستخدمين المستهدفين بناءً على فئة الإعلان
            $query = User::query();

            switch ($announcement->target_audience) {
                case 'teachers':
                    $query->where('role', 'teacher');
                    break;
                case 'students':
                    $query->where('role', 'student');
                    break;
                case 'parents':
                    $query->where('role', 'parent');
                    break;
                case 'all':
                default:
                    // إرسال للجميع ما عدا الحساب الذي أنشأ الإعلان
                    $query->where('id', '!=', $announcement->created_by);
                    break;
            }

            $users = $query->get();
            Notification::send($users, new NewAnnouncementNotification($announcement));

            Log::info("تم إرسال إشعار إعلان جديد لـ {$users->count()} مستخدم");
        } catch (\Exception $e) {
            Log::error('خطأ في إرسال إشعارات الإعلان: ' . $e->getMessage());
        }
    }

    /**
     * إرسال إشعار مخصص لمستخدم معين عبر جرس الإشعارات.
     * يُستخدم لأي حدث غير مصنف (مثل: الرسائل الجماعية).
     * 
     * @param User   $user المستخدم المستهدف
     * @param string $title عنوان الإشعار
     * @param string $messageText نص الإشعار
     * @param string $type نوع الإشعار: info, success, warning, danger
     * @param string|null $link رابط للتوجيه عند النقر
     */
    public function sendToUser(User $user, string $title, string $messageText, string $type = 'info', ?string $link = null): void
    {
        try {
            // استخدام نموذج SchoolNotification للإشعار البسيط
            $notification = \App\Models\SchoolNotification::create([
                'user_id' => $user->id,
                'title'   => $title,
                'message' => $messageText,
                'type'    => $type,
                'link'    => $link,
                'is_read' => false,
            ]);

            // بث الإشعار الفوري (Real-time Broadcast)
            broadcast(new \App\Events\SchoolNotificationSent($notification))->toOthers();
        } catch (\Exception $e) {
            Log::error('خطأ في إرسال إشعار مخصص: ' . $e->getMessage());
        }
    }

    /**
     * جلب عدد الإشعارات غير المقروءة لمستخدم.
     */
    public function getUnreadCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    /**
     * جلب إشعارات مستخدم مع تحديد العدد.
     */
    public function getUserNotifications(User $user, int $limit = 20)
    {
        return $user->notifications()->latest()->limit($limit)->get();
    }

    /**
     * تحديد جميع إشعارات المستخدم كمقروءة.
     */
    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications->markAsRead();
    }
}
