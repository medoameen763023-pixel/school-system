<?php

/**
 * ترحيل إنشاء جدول التقارير الذكية - ai_reports
 *
 * يخزن التقارير المولّدة تلقائياً (تقارير الطلاب، الصفوف، والملخصات التنفيذية).
 * كل تقرير يحتوي على بيانات مُهيكلة (JSON) ونص تحليلي بالعربية.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل الترحيل - إنشاء جدول التقارير الذكية.
     */
    public function up(): void
    {
        Schema::create('ai_reports', function (Blueprint $table) {
            $table->id();

            // نوع التقرير: طالب، صف، أو ملخص تنفيذي
            $table->enum('type', ['student', 'class', 'executive'])->comment('نوع التقرير');

            // علاقات: الطالب والصف والشعبة (حسب نوع التقرير)
            $table->foreignId('student_id')->nullable()->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();

            // الفترة الزمنية للتقرير
            $table->string('month', 7)->comment('الشهر بصيغة YYYY-MM');
            $table->string('academic_year', 20)->comment('السنة الدراسية');
            $table->string('semester', 5)->comment('الفصل الدراسي');

            // محتوى التقرير
            $table->json('content')->comment('البيانات المُهيكلة: درجات، حضور، سلوك، إلخ');
            $table->longText('narrative')->comment('النص التحليلي بالعربية');

            // من أنشأ التقرير
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // فهارس لتسريع الاستعلامات
            $table->index(['type', 'month']);
            $table->index(['student_id', 'month']);
            $table->index(['class_id', 'section_id', 'month']);
        });
    }

    /**
     * التراجع عن الترحيل - حذف الجدول.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_reports');
    }
};
