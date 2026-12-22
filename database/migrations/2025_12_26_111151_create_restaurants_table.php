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
        //   Schema::create('restaurants', function (Blueprint $table) {
        //         $table->id();
        //         $table->string('name');
        //         $table->string('slug')->unique();
        //         $table->string('domain')->nullable();
        //         $table->string('owner_id')->nullable();
        //         $table->string('email')->nullable();
        //         $table->string('phone')->nullable();
        //         $table->string('logo')->nullable();
        //         $table->string('cover_image')->nullable();
        //         $table->text('address')->nullable();
        //         $table->text('contact')->nullable();
        //         $table->text('business_hours')->nullable();
        //         $table->enum('status',['pending','active','suspended'])->default('pending');
        //         $table->timestamps();
        //  });

        Schema::create('restaurants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('domain')->nullable();
            $table->string('facebook_social_link')->nullable();
            $table->string('instagram_social_link')->nullable();
            $table->string('youtube_social_link')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable(); // Sirf column
            $table->decimal('lat', 10, 8)->nullable();
            $table->decimal('lng', 11, 8)->nullable();
            $table->json('address_components')->nullable();
            $table->text('address')->nullable();
            $table->string('timezone')->default('UTC');
            $table->string('currency', 3)->default('USD');
            $table->string('country_code', 2)->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('business_hours')->nullable();
            $table->enum('delivery_type', ['radius', 'polygon'])->default('radius');
            $table->decimal('delivery_radius_km', 8, 2)->default(5.00);
            $table->enum('status', ['pending', 'active', 'suspended'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
