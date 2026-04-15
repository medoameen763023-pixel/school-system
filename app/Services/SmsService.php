<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * خدمة الرسائل النصية القصيرة - SmsService
 * 
 * توفر واجهة موحدة لإرسال رسائل SMS عبر أي بوابة رسائل نصية.
 * تُقرأ الإعدادات (رابط API، المفتاح، اسم المرسل) من جدول الإعدادات.
 * مصممة لتكون عامة (Generic) وقابلة للتخصيص لدعم أي بوابة SMS.
 */
class SmsService
{
    /** رابط واجهة برمجة التطبيقات للبوابة */
    protected ?string $apiUrl;

    /** مفتاح المصادقة (API Key/Token) */
    protected ?string $apiKey;

    /** اسم المرسل الذي يظهر للمستلم */
    protected ?string $senderName;

    /** هل الخدمة مفعّلة؟ */
    protected bool $enabled;

    /**
     * تهيئة الخدمة بقراءة الإعدادات من قاعدة البيانات (مُخزّنة مؤقتاً).
     */
    public function __construct()
    {
        $settings = Setting::getAllCached();
        $this->apiUrl     = $settings['sms_api_url']['ar'] ?? null;
        $this->apiKey     = $settings['sms_api_key']['ar'] ?? null;
        $this->senderName = $settings['sms_sender_name']['ar'] ?? 'SchoolSMS';
        $this->enabled    = ($settings['sms_enabled']['ar'] ?? '0') === '1';
    }

    /**
     * التحقق من أن الخدمة مُهيّأة ومفعّلة.
     */
    public function isEnabled(): bool
    {
        return $this->enabled && $this->apiUrl && $this->apiKey;
    }

    /**
     * إرسال رسالة SMS لرقم هاتف محدد.
     * 
     * @param string $phone رقم الهاتف (يتم تنسيقه تلقائياً)
     * @param string $message نص الرسالة
     * @return bool هل تم الإرسال بنجاح؟
     */
    public function send(string $phone, string $message): bool
    {
        // التحقق من تفعيل الخدمة قبل المحاولة
        if (!$this->isEnabled()) {
            Log::info('SMS: الخدمة غير مفعّلة أو غير مُهيّأة، تم تخطي الإرسال إلى ' . $phone);
            return false;
        }

        // تنسيق رقم الهاتف ليتوافق مع الصيغة الدولية
        $phone = $this->formatPhone($phone);

        try {
            // إرسال الطلب لبوابة الـ SMS
            $response = Http::timeout(10)->post($this->apiUrl, [
                'api_key'    => $this->apiKey,
                'to'         => $phone,
                'message'    => $message,
                'sender'     => $this->senderName,
            ]);

            if ($response->successful()) {
                Log::info("SMS: تم إرسال الرسالة بنجاح إلى {$phone}");
                return true;
            }

            // تسجيل الفشل مع تفاصيل الاستجابة
            Log::warning("SMS: فشل الإرسال إلى {$phone}", [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error("SMS: خطأ أثناء الإرسال إلى {$phone}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * إرسال رسالة SMS لمجموعة أرقام دفعة واحدة.
     * 
     * @param array  $phones مصفوفة أرقام الهواتف
     * @param string $message نص الرسالة المشتركة
     * @return array نتائج الإرسال لكل رقم ['phone' => bool]
     */
    public function sendBulk(array $phones, string $message): array
    {
        $results = [];
        foreach ($phones as $phone) {
            // إرسال فردي لكل رقم وتسجيل النتيجة
            $results[$phone] = $this->send($phone, $message);
        }
        return $results;
    }

    /**
     * إرسال رسالة اختبارية للتحقق من صحة إعدادات بوابة SMS.
     */
    public function sendTest(string $phone): bool
    {
        $message = "✅ رسالة تجريبية\n"
            . "تم ربط نظام إدارة المدرسة بخدمة SMS بنجاح!\n"
            . "— نظام إدارة المدرسة";

        return $this->send($phone, $message);
    }

    /**
     * تنسيق رقم الهاتف للصيغة الدولية اليمنية (+967).
     * يزيل الأحرف غير الرقمية ويضيف رمز البلد إذا لزم الأمر.
     */
    protected function formatPhone(string $phone): string
    {
        // إزالة كل الأحرف غير الرقمية
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // إذا بدأ بصفر، يُزال ويُضاف رمز اليمن
        if (str_starts_with($phone, '0')) {
            $phone = '967' . substr($phone, 1);
        }

        // إذا لم يبدأ بـ 967، يُضاف تلقائياً
        if (!str_starts_with($phone, '967')) {
            $phone = '967' . $phone;
        }

        return $phone;
    }
}
