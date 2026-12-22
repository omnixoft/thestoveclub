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
        Schema::create('tables', function (Blueprint $table) {
            $table->id();
            $table->uuid('restaurant_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('waiter_id')->nullable();
            $table->string('table_name');
            $table->integer('seats')->default(2);
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->enum('booking_type', ['walk_in', 'online', 'none'])->default('none');
            $table->enum('status', ['available', 'booked', 'occupied', 'inactive'])->default('available')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
