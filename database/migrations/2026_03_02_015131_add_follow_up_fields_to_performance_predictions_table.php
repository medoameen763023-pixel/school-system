<?php

/**
 * هجرة: إضافة حقول المتابعة المتقدمة لجدول التنبؤات
 * 
 * تُضيف هذه الهجرة حقول جديدة لدعم:
 * - حالة المتابعة (جديد → قيد المعالجة → تمت المعالجة)
 * - ملاحظات المعلم/المسؤول عند تأكيد الاطلاع
 * - تاريخ المراجعة القادم (خطة المتابعة)
 * - إشعار ولي الأمر
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل الهجرة - إضافة الحقول الجديدة
     */
    public function up(): void
    {
        Schema::table('performance_predictions', function (Blueprint $table) {
            // حالة المتابعة: new (جديد), under_review (قيد المعالجة), resolved (تمت المعالجة)
            $table->string('status')->default('new')->after('is_acknowledged');
            
            // ملاحظات المعلم/المسؤول عند تأكيد الاطلاع
            $table->text('teacher_notes')->nullable()->after('status');
            
            // الإجراء المتخذ من قبل المعلم
            $table->string('action_taken')->nullable()->after('teacher_notes');
            
            // تاريخ المراجعة القادم (خطة المتابعة)
            $table->date('follow_up_date')->nullable()->after('action_taken');
            
            // هل تم إشعار ولي الأمر؟
            $table->boolean('parent_notified')->default(false)->after('follow_up_date');
            
            // تاريخ إشعار ولي الأمر
            $table->timestamp('parent_notified_at')->nullable()->after('parent_notified');

            // ملاحظات المتابعة اللاحقة (JSON array)
            $table->json('follow_up_notes')->nullable()->after('parent_notified_at');
        });
    }

    /**
     * التراجع عن الهجرة - حذف الحقول المضافة
     */
    public function down(): void
    {
        Schema::table('performance_predictions', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'teacher_notes',
                'action_taken',
                'follow_up_date',
                'parent_notified',
                'parent_notified_at',
                'follow_up_notes',
            ]);
        });
    }
};
