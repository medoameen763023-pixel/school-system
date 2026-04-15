<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * إشعار حالة طلب إجازة - LeaveRequestNotification
 * لا نستخدم ShouldQueue لأن الإشعار يجب أن يظهر فوراً.
 */
class LeaveRequestNotification extends Notification
{
    use Queueable;

    public function __construct(
        public LeaveRequest $leaveRequest,
        public string $status
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $statusAr = match($this->status) {
            'approved' => 'موافق عليه',
            'rejected' => 'مرفوض',
            default => $this->status,
        };

        return [
            'type' => 'leave_request_status',
            'title' => "📋 طلب الإجازة: {$statusAr}",
            'message' => "طلب الإجازة الخاص بك {$statusAr}",
            'leave_request_id' => $this->leaveRequest->id,
            'status' => $this->status,
        ];
    }
}
