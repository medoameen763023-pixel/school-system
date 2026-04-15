<?php

namespace App\Events;

use App\Models\Student;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * حدث (Event) - تسجيل طالب جديد
 * يتم إطلاقه فور إكمال عملية تسجيل أو قبول طالب جديد في المدرسة.
 * يُستخدم لإنشاء الإعدادات الافتراضية للطالب أو إرسال رسالة ترحيب عبر البريد / واتساب.
 */
class StudentEnrolled
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Student $student
    ) {}
}
