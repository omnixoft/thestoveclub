<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Branch;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\Restaurant;
use App\Models\StaffAttendance;
use App\Models\StockMovement;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * Local-only dummy data so the apps can be tested end-to-end without
 * touching the live website/database.
 *
 * Run: php artisan migrate:fresh --seed --seeder=DummyDataSeeder
 * (DesignTemplateSeeder runs first for menu/areas/branch.)
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            $this->command?->warn('DummyDataSeeder skipped: only runs in local/testing environment.');
            return;
        }

        $this->call(DesignTemplateSeeder::class);

        $restaurant = Restaurant::where('slug', 'the-stove-club')->first();
        $branch = Branch::where('restaurant_id', $restaurant->id)->first();

        // Keep the dummy restaurant open all day for testing.
        $restaurant->forceFill([
            'opening_time' => '00:00:00',
            'closing_time' => '23:59:59',
            'is_closed' => 0,
            'status' => 'active',
        ])->save();
        $branch?->forceFill([
            'opening_time' => '00:00:00',
            'closing_time' => '23:59:59',
            'is_closed' => 0,
        ])->save();

        $roles = ['super-admin', 'Restaurant', 'branch', 'branch-cashier', 'branch-kitchen', 'waiter', 'rider', 'user'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Test accounts for every panel/app. Password for all: password
        $accounts = [
            ['Branch Manager', 'branch@thestoveclub.test', 'branch'],
            ['Cashier', 'cashier@thestoveclub.test', 'branch-cashier'],
            ['Kitchen', 'kitchen@thestoveclub.test', 'branch-kitchen'],
            ['Waiter', 'waiter@thestoveclub.test', 'waiter'],
            ['Rider', 'rider@thestoveclub.test', 'rider'],
            ['Customer', 'customer@thestoveclub.test', 'user'],
        ];

        $users = [];
        foreach ($accounts as [$name, $email, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'status' => 'active']
            );
            $user->forceFill([
                'restaurant_id' => $restaurant->id,
                'branch_id' => $branch?->id,
                'status' => 'active',
                'salary_type' => 'monthly',
                'salary_amount' => $role === 'branch' ? 75000 : 35000,
                'shift_start_time' => '11:00:00',
                'shift_end_time' => '23:00:00',
            ])->save();
            if (!$user->hasRole($role)) {
                $user->assignRole($role);
            }
            $users[$role] = $user;
        }

        // Seed today's attendance for staff so "Present now" and rider assignment work immediately.
        foreach (['branch', 'branch-cashier', 'branch-kitchen', 'waiter', 'rider'] as $staffRole) {
            if (!isset($users[$staffRole])) {
                continue;
            }
            StaffAttendance::firstOrCreate(
                [
                    'user_id' => $users[$staffRole]->id,
                    'attendance_date' => now()->toDateString(),
                ],
                [
                    'restaurant_id' => $restaurant->id,
                    'branch_id' => $branch?->id,
                    'check_in_at' => now()->subHours(2),
                    'status' => 'present',
                    'source' => 'app',
                ]
            );
        }

        // Seed sample inventory items, initial stock movements, and a recipe.
        if (InventoryItem::where('restaurant_id', $restaurant->id)->count() === 0) {
            $itemsData = [
                ['Chicken Breast', 'meat', 'kg', 25.0, 5.0, 850.0],
                ['Cooking Oil', 'dry', 'litre', 18.0, 4.0, 520.0],
                ['Cheddar Cheese', 'dairy', 'kg', 4.0, 5.0, 1800.0], // intentionally low stock
                ['Takeaway Boxes', 'packaging', 'piece', 120.0, 30.0, 25.0],
            ];
            $createdItems = [];
            foreach ($itemsData as [$itemName, $cat, $unit, $qty, $min, $cost]) {
                $item = InventoryItem::create([
                    'restaurant_id' => $restaurant->id,
                    'branch_id' => $branch?->id,
                    'name' => $itemName,
                    'category' => $cat,
                    'unit' => $unit,
                    'current_quantity' => $qty,
                    'minimum_quantity' => $min,
                    'average_cost_per_unit' => $cost,
                    'is_active' => true,
                ]);
                StockMovement::create([
                    'inventory_item_id' => $item->id,
                    'branch_id' => $branch?->id,
                    'type' => 'purchase',
                    'quantity' => $qty,
                    'unit_cost' => $cost,
                    'total_cost' => $qty * $cost,
                    'supplier_name' => 'Local Wholesale Market',
                    'note' => 'Initial dummy stock',
                    'created_by' => $users['branch']->id ?? null,
                ]);
                $createdItems[] = $item;
            }

            $firstProduct = Product::where('restaurant_id', $restaurant->id)->first();
            if ($firstProduct && count($createdItems) >= 2) {
                ProductRecipe::create([
                    'product_id' => $firstProduct->id,
                    'inventory_item_id' => $createdItems[0]->id,
                    'quantity' => 0.25,
                ]);
                ProductRecipe::create([
                    'product_id' => $firstProduct->id,
                    'inventory_item_id' => $createdItems[3]->id,
                    'quantity' => 1,
                ]);
            }
        }

        // Seed sample notifications for staff.
        if (AppNotification::count() === 0 && isset($users['branch'])) {
            AppNotification::create([
                'user_id' => $users['branch']->id,
                'type' => 'low_stock',
                'title' => 'Low Stock Alert',
                'body' => 'Cheddar Cheese is below minimum level (4.0 / 5.0 kg).',
                'data' => ['category' => 'inventory'],
            ]);
            if (isset($users['branch-kitchen'])) {
                AppNotification::create([
                    'user_id' => $users['branch-kitchen']->id,
                    'type' => 'new_order',
                    'title' => 'New Kitchen Order',
                    'body' => 'Order is waiting in the kitchen queue.',
                    'data' => ['status' => 'accepted'],
                ]);
            }
        }

        // Tables for waiter testing.
        for ($i = 1; $i <= 6; $i++) {
            Table::firstOrCreate(
                ['branch_id' => $branch->id, 'table_name' => 'T' . $i],
                [
                    'restaurant_id' => $restaurant->id,
                    'seats' => 4,
                    'status' => 'available',
                ]
            );
        }

        // Sample orders in different statuses so every panel has data.
        if (Order::where('restaurant_id', $restaurant->id)->where('order_source', 'mobile')->count() === 0) {
            $product = Product::where('restaurant_id', $restaurant->id)->first();
            $samples = [
                ['pending', 'delivery', null],
                ['accepted', 'delivery', null],
                ['preparing', 'takeaway', null],
                ['ready', 'delivery', null],
                ['dispatched', 'delivery', $users['rider']->id],
                ['delivered', 'delivery', $users['rider']->id],
            ];

            foreach ($samples as [$status, $type, $riderId]) {
                $order = Order::create([
                    'unique_order_id' => 'DUMMY-' . strtoupper(Str::random(6)),
                    'restaurant_id' => $restaurant->id,
                    'branch_id' => $branch->id,
                    'order_type' => $type,
                    'order_source' => 'mobile',
                    'payment_method' => 'cod',
                    'payment_status' => $status === 'delivered' ? 'paid' : 'unpaid',
                    'order_status' => $status,
                    'subtotal' => $product?->price ?? 1000,
                    'delivery_charges' => $type === 'delivery' ? 150 : 0,
                    'total_amount' => ($product?->price ?? 1000) + ($type === 'delivery' ? 150 : 0),
                    'delivery_name' => 'Dummy Customer',
                    'delivery_phone' => '03001234567',
                    'full_address' => 'Block 6, Gulshan-e-Iqbal, Karachi',
                    'rider_id' => $riderId,
                    'rider_name' => $riderId ? 'Rider' : null,
                ]);

                if ($product) {
                    $order->items()->create([
                        'product_id' => $product->id,
                        'item_name_snapshot' => $product->name,
                        'price_snapshot' => $product->price,
                        'quantity' => 1,
                        'total_price' => $product->price,
                    ]);
                }
            }
        }

        $this->command?->info('Dummy data ready. Test accounts (password: password):');
        foreach ($accounts as [, $email, $role]) {
            $this->command?->info("  {$role}: {$email}");
        }
    }
}
