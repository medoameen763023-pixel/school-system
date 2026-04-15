<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('parent_students')) {
            Schema::table('parent_students', function (Blueprint $table) {
                if (!Schema::hasColumn('parent_students', 'relation')) {
                    $table->string('relation')->default('parent');
                }
            });
        } else {
            Schema::create('parent_students', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->string('relation')->default('parent'); // father, mother, guardian, etc
                $table->timestamps();

                $table->unique(['parent_id', 'student_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('parent_students') && Schema::hasColumn('parent_students', 'relation')) {
            Schema::table('parent_students', function (Blueprint $table) {
                $table->dropColumn('relation');
            });
        }
    }
};
