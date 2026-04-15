<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // First change enum to string to allow new values
        Schema::table('grades', function (Blueprint $table) {
            $table->string('exam_type', 20)->default('monthly_1')->change();
        });

        // Convert old data
        DB::table('grades')->where('exam_type', 'monthly')->update(['exam_type' => 'monthly_1']);
        DB::table('grades')->where('exam_type', 'midterm')->update(['exam_type' => 'monthly_2']);
    }

    public function down(): void
    {
        // Convert data back
        DB::table('grades')->where('exam_type', 'monthly_1')->update(['exam_type' => 'monthly']);
        DB::table('grades')->where('exam_type', 'monthly_2')->update(['exam_type' => 'midterm']);

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE `grades` MODIFY `exam_type` ENUM('monthly','midterm','final') NOT NULL DEFAULT 'monthly'");
        }
    }
};
