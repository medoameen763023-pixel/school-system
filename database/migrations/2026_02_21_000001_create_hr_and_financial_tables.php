<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Employees table (non-teaching staff)
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name_ar', 100);
            $table->string('full_name_en', 100)->nullable();
            $table->string('employee_id', 20)->unique();
            $table->string('job_title');
            $table->string('department')->nullable();
            $table->string('phone', 20)->nullable();
            $table->decimal('salary', 10, 2)->default(0);
            $table->enum('contract_type', ['full_time', 'part_time', 'temporary'])->default('full_time');
            $table->date('hire_date')->nullable();
            $table->string('national_id', 30)->nullable();
            $table->string('bank_account', 50)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // 2. Add HR fields to teachers
        Schema::table('teachers', function (Blueprint $table) {
            $table->decimal('salary', 10, 2)->default(0)->after('status');
            $table->string('job_title')->default('معلم')->after('salary');
            $table->enum('contract_type', ['full_time', 'part_time', 'per_class'])->default('full_time')->after('job_title');
            $table->string('national_id', 30)->nullable()->after('contract_type');
            $table->string('bank_account', 50)->nullable()->after('national_id');
        });

        // 3. Employee Advances (سلف)
        Schema::create('employee_advances', function (Blueprint $table) {
            $table->id();
            $table->morphs('advanceable'); // advanceable_id + advanceable_type (Teacher or Employee)
            $table->decimal('amount', 10, 2);
            $table->date('advance_date');
            $table->string('deduct_month', 7)->nullable(); // e.g. 2026-03
            $table->enum('status', ['pending', 'deducted', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. Payrolls
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->enum('status', ['draft', 'approved', 'paid'])->default('draft');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Payroll Slips
        Schema::create('payroll_slips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->cascadeOnDelete();
            $table->morphs('employee'); // employee_id + employee_type (Teacher or Employee)
            $table->decimal('basic_salary', 10, 2)->default(0);
            $table->decimal('bonuses', 10, 2)->default(0);
            $table->decimal('deductions', 10, 2)->default(0);
            $table->decimal('advances_deducted', 10, 2)->default(0);
            $table->decimal('net_salary', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Discounts table
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en')->nullable();
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 8, 2);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Add discount fields to fee_invoices
        Schema::table('fee_invoices', function (Blueprint $table) {
            $table->foreignId('discount_id')->nullable()->after('fee_type_id')
                ->constrained('discounts')->nullOnDelete();
            $table->decimal('discount_amount', 10, 2)->default(0)->after('discount_id');
        });
    }

    public function down(): void
    {
        Schema::table('fee_invoices', function (Blueprint $table) {
            $table->dropForeign(['discount_id']);
            $table->dropColumn(['discount_id', 'discount_amount']);
        });
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('payroll_slips');
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('employee_advances');
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['salary', 'job_title', 'contract_type', 'national_id', 'bank_account']);
        });
        Schema::dropIfExists('employees');
    }
};
