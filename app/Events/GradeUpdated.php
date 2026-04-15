<?php

namespace App\Events;

use App\Models\Grade;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * حدث (Event) - تحديث الدرجات
 * يُطلق هذا الحدث عندما يتم إضافة أو تعديل درجات الطالب في مادة معينة.
 * يستخدم لإرسال تنبيهات تلقائية لولي الأمر أو الطالب فور رصد الدرجة.
 */
class GradeUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Grade $grade
    ) {}
}
