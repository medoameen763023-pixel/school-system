<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ترحيل: إضافة حقول قنوات الإرسال الخارجية لجدول الرسائل
 * 
 * يتيح هذا الترحيل إرسال الرسائل عبر قنوات متعددة (واتساب، SMS)
 * بالإضافة إلى الرسالة الداخلية التقليدية، مع تتبع حالة التسليم.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // هل تم إرسال الرسالة عبر واتساب؟
            $table->boolean('send_whatsapp')->default(false)->after('is_read');
            // هل تم إرسال الرسالة عبر SMS؟
            $table->boolean('send_sms')->default(false)->after('send_whatsapp');
            // رقم الهاتف الخارجي (للإرسال لأرقام خارج النظام)
            $table->string('external_phone', 20)->nullable()->after('send_sms');
            // حالة التسليم الخارجي: pending, sent, failed
            $table->enum('delivery_status', ['pending', 'sent', 'failed', 'none'])->default('none')->after('external_phone');
            // ملاحظات التسليم (رسالة الخطأ في حال الفشل)
            $table->string('delivery_notes', 500)->nullable()->after('delivery_status');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn([
                'send_whatsapp',
                'send_sms',
                'external_phone',
                'delivery_status',
                'delivery_notes',
            ]);
        });
    }
};
