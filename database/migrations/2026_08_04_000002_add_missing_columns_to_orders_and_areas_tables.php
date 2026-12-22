<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'area_id')) {
                $table->unsignedBigInteger('area_id')->nullable()->after('branch_id');
            }
            if (! Schema::hasColumn('orders', 'order_delivery_time')) {
                $table->timestamp('order_delivery_time')->nullable()->after('order_status');
            }
        });

        Schema::table('areas', function (Blueprint $table) {
            if (! Schema::hasColumn('areas', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('name');
            }
            if (! Schema::hasColumn('areas', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'order_delivery_time')) {
                $table->dropColumn('order_delivery_time');
            }
            if (Schema::hasColumn('orders', 'area_id')) {
                $table->dropColumn('area_id');
            }
        });

        Schema::table('areas', function (Blueprint $table) {
            if (Schema::hasColumn('areas', 'longitude')) {
                $table->dropColumn('longitude');
            }
            if (Schema::hasColumn('areas', 'latitude')) {
                $table->dropColumn('latitude');
            }
        });
    }
};
