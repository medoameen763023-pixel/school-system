<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * إنشاء جدول عمليات توليد الجداول الذكية
 * يخزّن كل عملية توليد مع إعداداتها ونتائجها
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetable_generations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // "جدول الفصل الأول 2026"
            $table->string('semester', 20);
            $table->string('academic_year', 20);
            $table->enum('status', ['draft', 'generating', 'completed', 'failed', 'published'])->default('draft');
            $table->json('config')->nullable(); // {"periods_per_day":7, "days":[0,1,2,3,4], ...}
            $table->json('stats')->nullable(); // {"conflicts":0, "teacher_balance":0.92, "time_ms":1200}
            $table->json('generated_data')->nullable(); // الجدول المولّد (مؤقت قبل النشر)
            $table->foreignId('generated_by')->constrained('users');
            $table->timestamp('published_at')->nullable();
            $table->text('error_log')->nullable(); // سجل الأخطاء عند الفشل
            $table->timestamps();

            $table->index(['semester', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetable_generations');
    }
};
