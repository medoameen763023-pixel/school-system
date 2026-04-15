<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('student_id', 20)->unique();
            $table->string('full_name_ar', 100);
            $table->string('full_name_en', 100);
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->string('photo', 255)->nullable();
            $table->string('parent_name', 100);
            $table->string('parent_phone', 20);
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'transferred', 'graduated'])->default('active');
            $table->date('enrollment_date')->useCurrent();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
