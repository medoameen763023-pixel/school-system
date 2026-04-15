<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Setting;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

/**
 * متحكم إعدادات النظام الأساسية - SettingsController
 * 
 * يتيح لمدير النظام الشامل التحكم في كل المتغيرات التي يُبنى عليها النظام
 * (مثل: اسم المدرسة، العام الدراسي الحالي، الفصل، إعدادات الدفع البنكي، والربط بخدمات واتساب).
 */
class SettingsController extends Controller
{
    /**
     * عرض شاشة إعدادات النظام وعرض القيم الحالية المحفوظة.
     */
    public function index()
    {
        $settings = Setting::pluck('value_ar', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * تحديث وحفظ قيم الإعدادات المختلفة.
     */
    public function update(UpdateSettingsRequest $request)
    {
        $settingsData = [
            'school_name' => ['value_ar' => $request->school_name_ar, 'value_en' => $request->school_name_en],
            'academic_year' => ['value_ar' => $request->academic_year, 'value_en' => $request->academic_year],
            'current_semester' => ['value_ar' => $request->current_semester, 'value_en' => $request->current_semester],
            'school_type' => ['value_ar' => $request->school_type, 'value_en' => $request->school_type],

            // Payment Integrations (Manual Transfer)
            'bank_name' => ['value_ar' => $request->bank_name, 'value_en' => $request->bank_name],
            'bank_account_number' => ['value_ar' => $request->bank_account_number, 'value_en' => $request->bank_account_number],
            'bank_account_name' => ['value_ar' => $request->bank_account_name, 'value_en' => $request->bank_account_name],
            'bank_contact_phone' => ['value_ar' => $request->bank_contact_phone, 'value_en' => $request->bank_contact_phone],

            // WhatsApp API
            'whatsapp_enabled' => ['value_ar' => $request->whatsapp_enabled ? '1' : '0', 'value_en' => $request->whatsapp_enabled ? '1' : '0'],
            'whatsapp_api_url' => ['value_ar' => $request->whatsapp_api_url, 'value_en' => $request->whatsapp_api_url],
            'whatsapp_api_token' => ['value_ar' => $request->whatsapp_api_token, 'value_en' => $request->whatsapp_api_token],
            'whatsapp_instance_id' => ['value_ar' => $request->whatsapp_instance_id, 'value_en' => $request->whatsapp_instance_id],

            // SMS Gateway Settings (إعدادات بوابة الرسائل النصية)
            'sms_enabled' => ['value_ar' => $request->sms_enabled ? '1' : '0', 'value_en' => $request->sms_enabled ? '1' : '0'],
            'sms_api_url' => ['value_ar' => $request->sms_api_url, 'value_en' => $request->sms_api_url],
            'sms_api_key' => ['value_ar' => $request->sms_api_key, 'value_en' => $request->sms_api_key],
            'sms_sender_name' => ['value_ar' => $request->sms_sender_name, 'value_en' => $request->sms_sender_name],
        ];

        foreach ($settingsData as $key => $values) {
            if ($values['value_ar'] !== null) {
                Setting::updateOrCreate(['key' => $key], $values);
            }
        }

        return back()->with('success', __('Saved successfully'));
    }

    /**
     * إرسال رسالة اختبارية لتجربة نجاح ربط واتساب API.
     */
    public function testWhatsApp(Request $request)
    {
        $request->validate([
            'test_phone' => 'required|string|min:9',
        ]);

        $whatsapp = app(WhatsAppService::class);

        if (!$whatsapp->isEnabled()) {
            return back()->with('error', __('خدمة WhatsApp غير مفعلة أو غير مهيأة. يرجى حفظ الإعدادات أولاً.'));
        }

        $result = $whatsapp->sendTest($request->test_phone);

        if ($result) {
            return back()->with('success', __('تم إرسال رسالة تجريبية بنجاح!'));
        }

        return back()->with('error', __('فشل إرسال الرسالة. تحقق من الإعدادات والاتصال.'));
    }

    /**
     * إرسال رسالة اختبارية لتجربة نجاح ربط بوابة SMS.
     */
    public function testSms(Request $request)
    {
        $request->validate([
            'test_phone_sms' => 'required|string|min:9',
        ]);

        $smsService = app(\App\Services\SmsService::class);

        if (!$smsService->isEnabled()) {
            return back()->with('error', __('خدمة SMS غير مفعلة أو غير مهيأة. يرجى حفظ الإعدادات أولاً.'));
        }

        $result = $smsService->sendTest($request->test_phone_sms);

        if ($result) {
            return back()->with('success', __('تم إرسال رسالة SMS تجريبية بنجاح!'));
        }

        return back()->with('error', __('فشل إرسال رسالة SMS. تحقق من الإعدادات والاتصال.'));
    }
}
