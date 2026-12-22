<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            if (! Schema::hasColumn('branches', 'is_closed')) {
                $table->boolean('is_closed')->default(false)->after('phone');
            }
            if (! Schema::hasColumn('branches', 'close_reason')) {
                $table->text('close_reason')->nullable()->after('is_closed');
            }
        });

        Schema::table('restaurants', function (Blueprint $table) {
            if (! Schema::hasColumn('restaurants', 'theme_colors')) {
                $table->json('theme_colors')->nullable()->after('close_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            if (Schema::hasColumn('branches', 'close_reason')) {
                $table->dropColumn('close_reason');
            }
            if (Schema::hasColumn('branches', 'is_closed')) {
                $table->dropColumn('is_closed');
            }
        });

        Schema::table('restaurants', function (Blueprint $table) {
            if (Schema::hasColumn('restaurants', 'theme_colors')) {
                $table->dropColumn('theme_colors');
            }
        });
    }
};
