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
        // 1. Routes (Lines)
        Schema::create('transport_routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('cost', 10, 2)->default(0.00);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Vehicles (Buses/Vans)
        Schema::create('transport_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number')->unique();
            $table->integer('capacity')->default(20);
            $table->string('driver_name');
            $table->string('driver_phone')->nullable();
            $table->foreignId('route_id')->constrained('transport_routes')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Subscribers (Students)
        Schema::create('transport_subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('route_id')->constrained('transport_routes')->onDelete('cascade');
            $table->foreignId('vehicle_id')->nullable()->constrained('transport_vehicles')->onDelete('set null');
            $table->enum('subscription_type', ['two_way', 'one_way'])->default('two_way');
            $table->timestamps();

            // Prevent duplicate records for the same student
            $table->unique('student_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_subscribers');
        Schema::dropIfExists('transport_vehicles');
        Schema::dropIfExists('transport_routes');
    }
};
