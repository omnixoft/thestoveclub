<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'salary_type')) {
                $table->string('salary_type')->nullable()->default('monthly');
            }
            if (! Schema::hasColumn('users', 'salary_amount')) {
                $table->decimal('salary_amount', 12, 2)->nullable()->default(0);
            }
            if (! Schema::hasColumn('users', 'shift_start_time')) {
                $table->time('shift_start_time')->nullable();
            }
            if (! Schema::hasColumn('users', 'shift_end_time')) {
                $table->time('shift_end_time')->nullable();
            }
            if (! Schema::hasColumn('users', 'weekly_off_day')) {
                $table->string('weekly_off_day')->nullable();
            }
        });

        if (! Schema::hasTable('staff_attendances')) {
            Schema::create('staff_attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->uuid('restaurant_id')->nullable()->index();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->date('attendance_date')->index();
                $table->timestamp('check_in_at')->nullable();
                $table->timestamp('check_out_at')->nullable();
                $table->decimal('check_in_latitude', 10, 7)->nullable();
                $table->decimal('check_in_longitude', 10, 7)->nullable();
                $table->decimal('check_out_latitude', 10, 7)->nullable();
                $table->decimal('check_out_longitude', 10, 7)->nullable();
                $table->string('status')->default('present');
                $table->string('source')->default('app');
                $table->string('note')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'attendance_date']);
            });
        }

        if (! Schema::hasTable('inventory_items')) {
            Schema::create('inventory_items', function (Blueprint $table) {
                $table->id();
                $table->uuid('restaurant_id')->index();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->string('name');
                $table->string('category')->default('dry');
                $table->string('unit')->default('kg');
                $table->decimal('current_quantity', 12, 3)->default(0);
                $table->decimal('minimum_quantity', 12, 3)->default(0);
                $table->decimal('average_cost_per_unit', 12, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
                $table->unsignedBigInteger('branch_id')->nullable()->index();
                $table->string('type');
                $table->decimal('quantity', 12, 3);
                $table->decimal('unit_cost', 12, 2)->nullable();
                $table->decimal('total_cost', 12, 2)->nullable();
                $table->unsignedBigInteger('order_id')->nullable()->index();
                $table->string('supplier_name')->nullable();
                $table->string('note')->nullable();
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_recipes')) {
            Schema::create('product_recipes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('variant_id')->nullable()->index();
                $table->string('variant_name')->nullable();
                $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
                $table->decimal('quantity', 12, 3);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type')->index();
                $table->string('title');
                $table->text('body');
                $table->json('data')->nullable();
                $table->timestamp('read_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('product_recipes');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('staff_attendances');

        Schema::table('users', function (Blueprint $table) {
            foreach (['salary_type', 'salary_amount', 'shift_start_time', 'shift_end_time', 'weekly_off_day'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
