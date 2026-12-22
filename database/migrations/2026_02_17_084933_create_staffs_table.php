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
        Schema::create('staffs', function (Blueprint $table) {
            $table->id();

            // Links
            $table->unsignedBigInteger('user_id')->constrained()->onDelete('cascade');

            $table->unsignedBigInteger('branch_id')->constrained()->onDelete('cascade');

            // Basic Info & Documents
            $table->string('cnic_front')->nullable();
            $table->string('cnic_back')->nullable(); // Added back side
            $table->string('phone')->nullable();
            $table->string('cnic')->unique()->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('joining_date')->nullable();

            // Flexible Data
            $table->string('employee_id')->unique()->nullable();
            $table->string('bike_number')->nullable();
            $table->string('license_number')->nullable();
            $table->string('specialization')->nullable();
            $table->string('shift')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
