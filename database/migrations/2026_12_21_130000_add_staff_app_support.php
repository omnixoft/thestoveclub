<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Live rider location, shared with the customer tracking screen.
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'last_latitude')) {
                $table->decimal('last_latitude', 10, 7)->nullable();
            }
            if (! Schema::hasColumn('users', 'last_longitude')) {
                $table->decimal('last_longitude', 10, 7)->nullable();
            }
            if (! Schema::hasColumn('users', 'location_updated_at')) {
                $table->timestamp('location_updated_at')->nullable();
            }
        });

        Schema::table('tables', function (Blueprint $table) {
            if (! Schema::hasColumn('tables', 'note')) {
                $table->string('note')->nullable();
            }
            if (! Schema::hasColumn('tables', 'last_booked_at')) {
                $table->timestamp('last_booked_at')->nullable();
            }
            if (! Schema::hasColumn('tables', 'booking_time')) {
                $table->timestamp('booking_time')->nullable();
            }
        });

        // Audit trail + polling feed for kitchen/rider/waiter/cashier apps.
        if (! Schema::hasTable('order_status_histories')) {
            Schema::create('order_status_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('changed_by')->nullable()->index();
                $table->string('from_status')->nullable();
                $table->string('to_status');
                $table->string('note')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
        Schema::table('users', function (Blueprint $table) {
            foreach (['last_latitude', 'last_longitude', 'location_updated_at'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
