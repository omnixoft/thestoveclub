<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'variants')) {
                $table->json('variants')->nullable()->after('image');
            }
            if (! Schema::hasColumn('products', 'options')) {
                $table->json('options')->nullable()->after('variants');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'options')) {
                $table->dropColumn('options');
            }
            if (Schema::hasColumn('products', 'variants')) {
                $table->dropColumn('variants');
            }
        });
    }
};
