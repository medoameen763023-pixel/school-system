<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('fee_invoices', 'discount_id')) {
                $table->foreignId('discount_id')->nullable()->after('description')->constrained('discounts')->nullOnDelete();
            }
            if (!Schema::hasColumn('fee_invoices', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('discount_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fee_invoices', function (Blueprint $table) {
            if (Schema::hasColumn('fee_invoices', 'discount_id')) {
                $table->dropForeign(['discount_id']);
                $table->dropColumn('discount_id');
            }
            if (Schema::hasColumn('fee_invoices', 'discount_amount')) {
                $table->dropColumn('discount_amount');
            }
        });
    }
};
