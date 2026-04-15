<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_archives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('exam_type', 20);
            $table->decimal('grade', 5, 2);
            $table->decimal('max_grade', 5, 2);
            $table->enum('semester', ['1', '2']);
            $table->string('academic_year', 20);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->timestamp('archived_at')->useCurrent();
            $table->timestamps();

            $table->index(['student_id', 'academic_year'], 'ga_student_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_archives');
    }
};
