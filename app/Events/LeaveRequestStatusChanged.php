<?php

namespace App\Events;

use App\Models\LeaveRequest;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * حدث (Event) - تغير حالة طلب الإجازة
 * ينطلق حين يقوم المشرف أو المدير بالموافقة أو الرفض على طلب إجازة (لمعلم أو موظف).
 * يقوم بتمرير الطلب مع الحالة الجديدة للتعامل معها (مثل إرسال إشعار للموظف).
 */
class LeaveRequestStatusChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public LeaveRequest $leaveRequest,
        public string $newStatus
    ) {}
}
