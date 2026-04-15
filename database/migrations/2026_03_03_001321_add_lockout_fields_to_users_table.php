<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * هجرة إضافة حقول قفل الحساب لجدول المستخدمين.
 *
 * تضيف حقلين جديدين لتتبع محاولات تسجيل الدخول الفاشلة وقفل الحساب مؤقتاً:
 * - failed_login_attempts: عدد المحاولات الفاشلة المتتالية
 * - locked_until: تاريخ ووقت انتهاء فترة القفل
 */
return new class extends Migration
{
    /**
     * تشغيل الهجرة - إضافة حقول القفل.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // عدد محاولات تسجيل الدخول الفاشلة المتتالية (يُعاد لـ 0 عند النجاح)
            $table->unsignedInteger('failed_login_attempts')->default(0)->after('two_factor_confirmed_at');

            // تاريخ ووقت انتهاء فترة القفل (null = غير مقفل)
            $table->timestamp('locked_until')->nullable()->after('failed_login_attempts');
        });
    }

    /**
     * التراجع عن الهجرة - حذف حقول القفل.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['failed_login_attempts', 'locked_until']);
        });
    }
};
