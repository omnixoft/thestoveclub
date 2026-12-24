<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
        });
        Schema::table('branches', fn (Blueprint $table) => $table->softDeletes());

        // One row = this dish is sold out in this branch.
        Schema::create('branch_sold_out', function (Blueprint $table) {
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->primary(['branch_id', 'product_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', ['cod', 'online', 'Cash', 'other', 'card'])->change();
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('status', ['success', 'failed', 'pending', 'refunded'])->default('pending')->change();
        });

        // Customer app orders used to be saved in Karachi time; everything else is UTC.
        if (DB::getDriverName() === 'mysql') {
            DB::table('orders')->where('order_source', 'mobile')
                ->update(['created_at' => DB::raw('created_at - INTERVAL 5 HOUR')]);
        }

        $this->mergeMisspelledCashierRole();
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function mergeMisspelledCashierRole(): void
    {
        $wrong = DB::table('roles')->where('name', 'branch-casher')->value('id');
        $right = DB::table('roles')->where('name', 'branch-cashier')->value('id');

        if ($wrong && ! $right) {
            DB::table('roles')->where('id', $wrong)->update(['name' => 'branch-cashier']);
        } elseif ($wrong) {
            $already = DB::table('model_has_roles')->where('role_id', $right)->pluck('model_id');
            DB::table('model_has_roles')->where('role_id', $wrong)->whereNotIn('model_id', $already)->update(['role_id' => $right]);
            DB::table('roles')->where('id', $wrong)->delete();
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('orders')->where('order_source', 'mobile')
                ->update(['created_at' => DB::raw('created_at + INTERVAL 5 HOUR')]);
        }
        Schema::dropIfExists('branch_sold_out');
        Schema::table('branches', fn (Blueprint $table) => $table->dropSoftDeletes());
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('sort_order');
        });
    }
};
