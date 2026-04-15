<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name_ar', 100)->nullable()->after('name');
            $table->string('full_name_en', 100)->nullable()->after('full_name_ar');
            $table->string('username', 50)->unique()->nullable()->after('full_name_en');
            $table->enum('role', ['admin', 'teacher', 'student', 'parent', 'employee'])->default('student')->after('username');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['full_name_ar', 'full_name_en', 'username', 'role', 'status']);
        });
    }
};
