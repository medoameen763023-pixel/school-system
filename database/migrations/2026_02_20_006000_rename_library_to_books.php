<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The old books table was likely unused or replaced, so we drop it if it exists.
        Schema::dropIfExists('books');
        
        // Rename the active library table to books
        Schema::rename('library', 'books');
    }

    public function down(): void
    {
        Schema::rename('books', 'library');
    }
};
