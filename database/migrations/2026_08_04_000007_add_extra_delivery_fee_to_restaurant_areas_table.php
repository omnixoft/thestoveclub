<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_areas', function (Blueprint $table) {
            if (! Schema::hasColumn('restaurant_areas', 'extra_delivery_fee')) {
                $table->integer('extra_delivery_fee')->default(0)->after('delivery_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_areas', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant_areas', 'extra_delivery_fee')) {
                $table->dropColumn('extra_delivery_fee');
            }
        });
    }
};
