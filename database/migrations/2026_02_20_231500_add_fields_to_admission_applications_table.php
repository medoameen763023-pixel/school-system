<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admission_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('admission_applications', 'student_first_name')) {
                $table->string('student_first_name')->nullable();
                $table->string('student_last_name')->nullable();
                $table->string('grade_level')->nullable();
                $table->date('date_of_birth')->nullable();
                $table->enum('gender', ['male', 'female'])->nullable();
                $table->string('parent_first_name')->nullable();
                $table->string('parent_last_name')->nullable();
                $table->string('parent_phone')->nullable();
                $table->string('parent_email')->nullable();
                $table->string('previous_school')->nullable();
                $table->text('medical_history')->nullable();
                $table->text('address')->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_applications', function (Blueprint $table) {
            $table->dropColumn([
                'student_first_name',
                'student_last_name',
                'grade_level',
                'date_of_birth',
                'gender',
                'parent_first_name',
                'parent_last_name',
                'parent_phone',
                'parent_email',
                'previous_school',
                'medical_history',
                'address',
                'status'
            ]);
        });
    }
};
