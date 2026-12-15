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
        Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id')->nullable()->constrained()->nullOnDelete();
                 $table->uuid('restaurant_id');
                $table->unsignedBigInteger('branch_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount',10,2);
                $table->string('method');
                $table->string('transaction_id')->nullable();
                $table->enum('status',['success','failed','pending'])->default('pending');
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
