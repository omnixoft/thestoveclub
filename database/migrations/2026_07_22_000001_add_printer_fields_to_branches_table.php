<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            if (! Schema::hasColumn('branches', 'printer_setup_done')) {
                $table->boolean('printer_setup_done')->default(false)->after('phone');
            }
            if (! Schema::hasColumn('branches', 'paper_width')) {
                $table->string('paper_width', 10)->default('80mm')->after('printer_setup_done');
            }
            if (! Schema::hasColumn('branches', 'printer_name')) {
                $table->string('printer_name', 120)->nullable()->after('paper_width');
            }
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            foreach (['printer_name', 'paper_width', 'printer_setup_done'] as $col) {
                if (Schema::hasColumn('branches', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
