<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurants', 'closed_from')) {
                $table->date('closed_from')->nullable()->after('off_until');
            }
            if (!Schema::hasColumn('restaurants', 'close_reason')) {
                $table->text('close_reason')->nullable()->after('closed_from');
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
