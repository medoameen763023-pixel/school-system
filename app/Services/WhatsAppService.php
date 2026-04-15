<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected ?string $apiUrl;
    protected ?string $apiToken;
    protected ?string $instanceId;
    protected bool $enabled;

    public function __construct()
    {
        $settings = Setting::getAllCached();
        $this->apiUrl = $settings['whatsapp_api_url']['ar'] ?? null;
        $this->apiToken = $settings['whatsapp_api_token']['ar'] ?? null;
        $this->instanceId = $settings['whatsapp_instance_id']['ar'] ?? null;
        $this->enabled = ($settings['whatsapp_enabled']['ar'] ?? '0') === '1';
    }

    /**
     * Check if WhatsApp service is configured and enabled
     */
    public function isEnabled(): bool
    {
        return $this->enabled && $this->apiUrl && $this->apiToken;
    }

    /**
     * Send a WhatsApp message via Ultramsg API
     */
    public function send(string $phone, string $message): bool
    {
        if (!$this->isEnabled()) {
            Log::info('WhatsApp: Service disabled or not configured, skipping message to ' . $phone);
            return false;
        }

        $phone = $this->formatPhone($phone);

        try {
            $response = Http::timeout(10)->post($this->apiUrl . '/messages/chat', [
                'token' => $this->apiToken,
                'to' => $phone,
                'body' => $message,
            ]);

            if ($response->successful()) {
                Log::info("WhatsApp: Message sent to {$phone}");
                return true;
            }

            Log::warning("WhatsApp: Failed to send to {$phone}", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error("WhatsApp: Exception sending to {$phone}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send attendance alert to parent
     */
    public function sendAttendanceAlert(string $phone, string $studentName, string $status, string $date): bool
    {
        $statusText = match ($status) {
            'absent' => 'غائب',
            'late' => 'متأخر',
            default => $status,
        };

        $message = "⚠️ *تنبيه حضور*\n\n"
            . "الطالب/ة: *{$studentName}*\n"
            . "الحالة: *{$statusText}*\n"
            . "التاريخ: {$date}\n\n"
            . "يرجى التواصل مع إدارة المدرسة في حال وجود عذر.\n"
            . "— نظام إدارة المدرسة";

        return $this->send($phone, $message);
    }

    /**
     * Send invoice notification to parent
     */
    public function sendInvoiceAlert(string $phone, string $studentName, float $amount, string $description): bool
    {
        $message = "📄 *فاتورة مالية جديدة*\n\n"
            . "الطالب/ة: *{$studentName}*\n"
            . "المبلغ: *{$amount} ر.ي*\n"
            . "الوصف: {$description}\n\n"
            . "يرجى تسديد المبلغ في أقرب وقت ممكن.\n"
            . "— نظام إدارة المدرسة";

        return $this->send($phone, $message);
    }

    /**
     * إرسال رسالة واتساب حرة النص (يدوياً من واجهة الرسائل).
     * يُضيف تلقائياً توقيع المدرسة في نهاية الرسالة.
     * 
     * @param string $phone رقم الهاتف المستلم
     * @param string $message نص الرسالة المراد إرسالها
     * @param string|null $senderName اسم المرسِل (اختياري)
     * @return bool هل تم الإرسال بنجاح؟
     */
    public function sendCustomMessage(string $phone, string $message, ?string $senderName = null): bool
    {
        // بناء نص الرسالة مع توقيع المدرسة
        $fullMessage = "💬 *رسالة من إدارة المدرسة*\n\n";
        
        // إضافة اسم المرسِل إن وُجد
        if ($senderName) {
            $fullMessage .= "المرسِل: *{$senderName}*\n\n";
        }
        
        $fullMessage .= $message . "\n\n— نظام إدارة المدرسة";

        return $this->send($phone, $fullMessage);
    }

    /**
     * إرسال رسالة اختبارية للتحقق من صحة إعدادات واتساب.
     */
    public function sendTest(string $phone): bool
    {
        $message = "✅ *رسالة تجريبية*\n\n"
            . "تم ربط نظام إدارة المدرسة بخدمة WhatsApp بنجاح!\n"
            . "— نظام إدارة المدرسة";

        return $this->send($phone, $message);
    }

    /**
     * إرسال رسالة واتساب لمجموعة أرقام دفعة واحدة (إرسال جماعي).
     * يُستخدم لإشعار أولياء أمور صف أو شعبة معينة.
     * 
     * @param array  $phones مصفوفة أرقام الهواتف
     * @param string $message نص الرسالة المشتركة
     * @return array نتائج الإرسال لكل رقم ['phone' => bool]
     */
    public function sendBulkMessage(array $phones, string $message): array
    {
        $results = [];
        foreach ($phones as $phone) {
            // إرسال فردي لكل رقم وتسجيل النتيجة
            $results[$phone] = $this->sendCustomMessage($phone, $message);
        }
        return $results;
    }

    /**
     * Format phone number for Yemen (+967)
     * تنسيق رقم الهاتف للصيغة الدولية اليمنية (+967)
     */
    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // If starts with 0, remove it and add 967
        // إذا بدأ بصفر، يُزال ويُضاف رمز اليمن
        if (str_starts_with($phone, '0')) {
            $phone = '967' . substr($phone, 1);
        }

        // If doesn't start with 967, add it
        // إذا لم يبدأ بـ 967، يُضاف تلقائياً
        if (!str_starts_with($phone, '967')) {
            $phone = '967' . $phone;
        }

        return $phone;
    }
}
