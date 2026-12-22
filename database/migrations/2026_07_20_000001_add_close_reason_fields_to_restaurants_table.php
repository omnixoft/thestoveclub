<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            if (! Schema::hasColumn('restaurants', 'is_closed')) {
                $table->boolean('is_closed')->default(false);
            }
            if (! Schema::hasColumn('restaurants', 'off_until')) {
                $table->date('off_until')->nullable();
            }
            if (! Schema::hasColumn('restaurants', 'opening_time')) {
                $table->time('opening_time')->nullable();
            }
            if (! Schema::hasColumn('restaurants', 'closing_time')) {
                $table->time('closing_time')->nullable();
            }
            if (! Schema::hasColumn('restaurants', 'closed_from')) {
                $table->date('closed_from')->nullable();
            }
            if (! Schema::hasColumn('restaurants', 'close_reason')) {
                $table->text('close_reason')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            if (Schema::hasColumn('restaurants', 'close_reason')) {
                $table->dropColumn('close_reason');
            }
            if (Schema::hasColumn('restaurants', 'closed_from')) {
                $table->dropColumn('closed_from');
            }
        });
    }
};
