<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * إنشاء جدول التنبؤات بالأداء الأكاديمي
 * يخزّن نتائج تحليل مسار الطالب ومؤشر الخطر
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->unsignedTinyInteger('risk_score')->default(0); // 0-100
            $table->json('factors')->nullable(); // {"grade_trend":"declining", "attendance_pct":65, ...}
            $table->text('prediction_text')->nullable(); // توضيح بالعربي
            $table->boolean('is_acknowledged')->default(false);
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('acknowledged_at')->nullable();
            $table->string('academic_year', 20);
            $table->string('semester', 20);
            $table->timestamps();

            $table->index(['student_id', 'academic_year', 'semester']);
            $table->index('risk_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_predictions');
    }
};
