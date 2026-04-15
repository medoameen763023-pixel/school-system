<?php

/**
 * جدول سجل البدائل المؤقتة - Substitute Logs Table
 *
 * يحفظ معلومات التبديل المؤقت للمعلمين حتى نتمكن من إرجاع المعلم الأصلي.
 * كل سجل يحتوي على: المعلم الأصلي، المعلم البديل، اليوم، الحصة، والحالة.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('substitute_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('timetable_id')->comment('معرّف الحصة في الجدول');
            $table->unsignedBigInteger('original_teacher_id')->comment('المعلم الأصلي');
            $table->unsignedBigInteger('substitute_teacher_id')->comment('المعلم البديل');
            $table->tinyInteger('day_of_week')->comment('رقم اليوم');
            $table->tinyInteger('period_number')->comment('رقم الحصة');
            $table->date('date')->comment('تاريخ التبديل');
            $table->enum('status', ['active', 'reverted'])->default('active')->comment('حالة التبديل');
            $table->unsignedBigInteger('applied_by')->nullable()->comment('من طبّق التبديل');
            $table->timestamp('reverted_at')->nullable()->comment('وقت الإرجاع');
            $table->timestamps();

            $table->foreign('timetable_id')->references('id')->on('timetables')->onDelete('cascade');
            $table->foreign('original_teacher_id')->references('id')->on('teachers')->onDelete('cascade');
            $table->foreign('substitute_teacher_id')->references('id')->on('teachers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('substitute_logs');
    }
};
