<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * إنشاء جدول تنبيهات الأداء الأكاديمي
 * يخزّن التنبيهات المرسلة للمعلمين بناءً على التنبؤات
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prediction_id')->constrained('performance_predictions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // المعلم المستلم
            $table->enum('type', ['dashboard', 'email', 'notification'])->default('dashboard');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_alerts');
    }
};
