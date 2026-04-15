<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * هجرة إضافة أعمدة المصادقة الثنائية (2FA) لجدول المستخدمين.
 *
 * تضيف 4 أعمدة جديدة:
 * - two_factor_secret: المفتاح السري المشفر لتطبيق Google Authenticator
 * - two_factor_recovery_codes: أكواد الاسترداد الاحتياطية المشفرة (JSON)
 * - two_factor_enabled: هل المصادقة الثنائية مُفعّلة
 * - two_factor_confirmed_at: تاريخ ووقت تأكيد تفعيل 2FA
 */
return new class extends Migration
{
    /**
     * تشغيل الهجرة - إضافة أعمدة 2FA.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // المفتاح السري لتطبيق المصادقة (مشفر بـ Laravel encrypt)
            $table->text('two_factor_secret')->nullable()->after('is_super_admin');

            // أكواد الاسترداد الاحتياطية (مشفرة، مخزنة كـ JSON)
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');

            // هل المصادقة الثنائية مُفعّلة لهذا المستخدم
            $table->boolean('two_factor_enabled')->default(false)->after('two_factor_recovery_codes');

            // تاريخ ووقت تأكيد تفعيل 2FA لأول مرة
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_enabled');
        });
    }

    /**
     * التراجع عن الهجرة - حذف أعمدة 2FA.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_secret',
                'two_factor_recovery_codes',
                'two_factor_enabled',
                'two_factor_confirmed_at',
            ]);
        });
    }
};
