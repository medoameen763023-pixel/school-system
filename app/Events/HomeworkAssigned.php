<?php

namespace App\Events;

use App\Models\Homework;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * حدث (Event) - تعيين واجب منزلي جديد
 * يُطلق عند قيام المعلم بنشر واجب دراسي جديد لصف أو شعبة محددة.
 * يساعد في إشعار الطلاب المستهدفين وأولياء أمورهم بوجود تكليف جديد.
 */
class HomeworkAssigned
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Homework $homework
    ) {}
}
