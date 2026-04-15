<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('from_class_id')->constrained('classes');
            $table->foreignId('to_class_id')->nullable()->constrained('classes');
            $table->foreignId('from_section_id')->nullable()->constrained('sections');
            $table->foreignId('to_section_id')->nullable()->constrained('sections');
            $table->string('academic_year', 20);
            $table->enum('status', ['promoted', 'retained', 'graduated'])->default('promoted');
            $table->unsignedBigInteger('promoted_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_promotions');
    }
};
