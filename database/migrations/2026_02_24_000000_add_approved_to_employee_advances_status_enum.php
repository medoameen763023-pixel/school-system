<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE employee_advances MODIFY COLUMN status ENUM('pending', 'approved', 'deducted', 'cancelled') DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        // For down, we just revert to the original if possible, but safe to leave it
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE employee_advances MODIFY COLUMN status ENUM('pending', 'deducted', 'cancelled') DEFAULT 'pending'");
        }
    }
};
