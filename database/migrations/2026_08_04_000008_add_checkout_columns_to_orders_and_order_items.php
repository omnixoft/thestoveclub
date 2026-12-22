<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'meta_event_id')) {
                $table->string('meta_event_id', 64)->nullable()->after('id');
            }
            if (! Schema::hasColumn('orders', 'rider_name')) {
                $table->string('rider_name')->nullable()->after('delivery_phone');
            }
            if (! Schema::hasColumn('orders', 'full_address')) {
                $table->text('full_address')->nullable()->after('delivery_address');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'variant')) {
                $table->text('variant')->nullable()->after('quantity');
            }
            if (! Schema::hasColumn('order_items', 'option')) {
                $table->string('option')->nullable()->after('variant');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['full_address', 'rider_name', 'meta_event_id'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            foreach (['option', 'variant'] as $col) {
                if (Schema::hasColumn('order_items', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
