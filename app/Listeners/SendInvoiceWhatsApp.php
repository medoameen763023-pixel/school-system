<?php

namespace App\Listeners;

use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * مستمع الأحداث (Listener) - إرسال الفاتورة عبر واتس آب
 * يستمع لحدث إصدار فاتورة رسوم جديدة، ليقوم بإرسال رسالة آلية عبر حساب
 * الواتس آب المسجل لضمان إعلام ولي الأمر بالمبلغ المستحق ووصفه.
 */
class SendInvoiceWhatsApp implements ShouldQueue
{
    public function handle($event): void
    {
        $invoice = $event->invoice ?? $event->feeInvoice ?? null;
        if (!$invoice) return;

        $student = $invoice->student;
        if (!$student) return;

        $parentPhone = $student->parent_phone;
        if (!$parentPhone) return;

        try {
            $whatsapp = app(WhatsAppService::class);
            if (!$whatsapp->isEnabled()) return;

            $description = $invoice->feeType->name_ar ?? $invoice->description ?? 'رسوم مدرسية';

            $whatsapp->sendInvoiceAlert(
                $parentPhone,
                $student->full_name_ar,
                $invoice->amount,
                $description
            );
        } catch (\Exception $e) {
            Log::error('WhatsApp invoice alert failed: ' . $e->getMessage());
        }
    }
}
