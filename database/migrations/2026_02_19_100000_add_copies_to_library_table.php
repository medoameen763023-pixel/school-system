<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('library', function (Blueprint $table) {
            if (!Schema::hasColumn('library', 'isbn')) {
                $table->string('isbn', 30)->nullable()->after('author');
            }
            if (!Schema::hasColumn('library', 'total_copies')) {
                $table->unsignedInteger('total_copies')->default(1)->after('isbn');
            }
            if (!Schema::hasColumn('library', 'available_copies')) {
                $table->unsignedInteger('available_copies')->default(1)->after('total_copies');
            }
        });
    }

    public function down(): void
    {
        Schema::table('library', function (Blueprint $table) {
            $table->dropColumn(['isbn', 'total_copies', 'available_copies']);
        });
    }
};
