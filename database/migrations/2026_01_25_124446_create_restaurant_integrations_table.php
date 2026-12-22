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
        // Database migration for Integration Settings
        Schema::create('restaurant_integrations', function (Blueprint $table) {
            $table->id();
            $table->uuid('restaurant_id');
            $table->string('stripe_key')->nullable();
            $table->string('stripe_secret')->nullable();
            $table->string('paypal_client_id')->nullable();
            $table->string('fb_pixel_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_integrations');
    }
};
