<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->tinyInteger('day_of_week')->comment('1=Sunday, 7=Saturday');
            $table->tinyInteger('period_number');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room', 50)->nullable();
            $table->enum('semester', ['1', '2']);
            $table->string('academic_year', 20);
            $table->timestamps();

            $table->index(['class_id', 'section_id', 'day_of_week', 'semester'], 'timetable_schedule_index');
            $table->index(['teacher_id', 'day_of_week', 'semester'], 'timetable_teacher_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
