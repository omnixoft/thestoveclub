<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            if (! Schema::hasColumn('branches', 'opening_time')) {
                $table->time('opening_time')->default('19:00:00')->after('phone');
            }
            if (! Schema::hasColumn('branches', 'closing_time')) {
                $table->time('closing_time')->default('02:00:00')->after('opening_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            if (Schema::hasColumn('branches', 'closing_time')) {
                $table->dropColumn('closing_time');
            }
            if (Schema::hasColumn('branches', 'opening_time')) {
                $table->dropColumn('opening_time');
            }
        });
    }
};
