<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admission_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('admission_applications', 'student_photo')) {
                $table->string('student_photo')->nullable()->after('address');
                $table->string('birth_certificate')->nullable()->after('student_photo');
                $table->string('payment_receipt')->nullable()->after('birth_certificate');
                $table->string('payment_method')->nullable()->default('bank_transfer')->after('payment_receipt');
                $table->string('payment_reference')->nullable()->after('payment_method');
                $table->boolean('registration_fee_paid')->default(false)->after('payment_reference');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admission_applications', function (Blueprint $table) {
            $table->dropColumn([
                'student_photo', 'birth_certificate', 'payment_receipt',
                'payment_method', 'payment_reference', 'registration_fee_paid',
            ]);
        });
    }
};
