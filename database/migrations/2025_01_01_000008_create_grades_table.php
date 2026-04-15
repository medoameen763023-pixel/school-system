<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->enum('exam_type', ['monthly', 'midterm', 'final']);
            $table->decimal('grade', 5, 2);
            $table->decimal('max_grade', 5, 2);
            $table->enum('semester', ['1', '2']);
            $table->string('academic_year', 20);
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('teachers');
            $table->timestamps();

            $table->index(['student_id', 'subject_id', 'semester', 'academic_year'], 'grades_student_subject_semester_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
