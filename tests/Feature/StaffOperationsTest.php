<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffOperationsTest extends TestCase
{
    use RefreshDatabase;

    private string $restaurantId;

    private int $branchId;

    private int $productId;

    private array $users = [];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-22 12:00:00', 'Asia/Karachi')->utc());

        foreach (['super-admin', 'Restaurant', 'branch', 'branch-cashier', 'branch-kitchen', 'waiter', 'rider', 'user'] as $role) {
            Role::create(['name' => $role]);
        }

        $this->restaurantId = (string) Str::uuid();
        DB::table('restaurants')->insert([
            'id' => $this->restaurantId, 'name' => 'The Stove Club',
            'slug' => 'the-stove-club', 'status' => 'active',
            'opening_time' => '00:00:00', 'closing_time' => '23:59:59',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $categoryId = DB::table('categories')->insertGetId([
            'restaurant_id' => $this->restaurantId, 'name' => 'Burgers', 'status' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->productId = DB::table('products')->insertGetId([
            'restaurant_id' => $this->restaurantId, 'category_id' => $categoryId,
            'name' => 'Zinger Burger', 'slug' => 'zinger-burger', 'price' => 650,
            'is_available' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $cityId = DB::table('cities')->insertGetId([
            'restaurant_id' => $this->restaurantId, 'name' => 'Karachi',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->branchId = DB::table('branches')->insertGetId([
            'restaurant_id' => $this->restaurantId, 'area_id' => '[]', 'city_id' => $cityId,
            'name' => 'Main Branch', 'opening_time' => '00:00:00', 'closing_time' => '23:59:59',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        foreach (['branch', 'branch-cashier', 'branch-kitchen', 'waiter', 'rider'] as $role) {
            $user = User::create([
                'name' => ucfirst($role), 'email' => $role.'@example.com',
                'password' => 'password123', 'status' => 'active',
            ]);
            $user->forceFill([
                'restaurant_id' => $this->restaurantId,
                'branch_id' => $this->branchId,
                'salary_type' => 'monthly',
                'salary_amount' => 30000,
                'shift_start_time' => '11:00:00',
            ])->save();
            $user->assignRole($role);
            $this->users[$role] = $user;
        }
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function token(string $role): string
    {
        return $this->users[$role]->createToken('test')->plainTextToken;
    }

    public function test_attendance_check_in_out_present_now_and_report(): void
    {
        $waiterToken = $this->token('waiter');

        $this->withToken($waiterToken)->postJson('/api/v1/staff/attendance/check-in', [
            'latitude' => 24.92,
            'longitude' => 67.09,
        ])->assertOk()->assertJsonPath('data.status', 'late'); // 12:00 > 11:00 + 15m

        // Duplicate check-in rejected
        $this->withToken($waiterToken)->postJson('/api/v1/staff/attendance/check-in')
            ->assertStatus(422);

        $this->app['auth']->forgetGuards();
        $managerToken = $this->token('branch');

        $this->withToken($managerToken)->getJson('/api/v1/staff/attendance/present-now')
            ->assertOk()
            ->assertJsonPath('data.total_present', 1);

        $this->withToken($managerToken)->getJson('/api/v1/staff/attendance/report?month=2026-12')
            ->assertOk()
            ->assertJsonStructure(['data' => ['month', 'staff']]);

        $this->app['auth']->forgetGuards();
        Carbon::setTestNow(Carbon::parse('2026-12-22 18:00:00', 'Asia/Karachi')->utc());
        $this->withToken($waiterToken)->postJson('/api/v1/staff/attendance/check-out')
            ->assertOk()
            ->assertJsonPath('data.user_id', $this->users['waiter']->id);
    }

    public function test_assign_rider_requires_checked_in_and_free_rider_when_attendance_active(): void
    {
        // Manager checks in so branch attendance is active today, rider does NOT check in yet.
        $managerToken = $this->token('branch');
        $this->withToken($managerToken)->postJson('/api/v1/staff/attendance/check-in')->assertOk();

        $orderId = DB::table('orders')->insertGetId([
            'unique_order_id' => 'ORD-RIDER-1',
            'restaurant_id' => $this->restaurantId,
            'branch_id' => $this->branchId,
            'order_type' => 'delivery',
            'order_source' => 'mobile',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'order_status' => 'ready',
            'subtotal' => 650, 'delivery_charges' => 100, 'total_amount' => 750,
            'delivery_name' => 'Ali', 'delivery_phone' => '03001234567',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Unchecked-in rider should be rejected
        $this->withToken($managerToken)->postJson("/api/v1/staff/orders/{$orderId}/assign-rider", [
            'rider_id' => $this->users['rider']->id,
        ])->assertStatus(422);

        // Rider checks in, then assignment succeeds and notifies rider
        $this->app['auth']->forgetGuards();
        $riderToken = $this->token('rider');
        $this->withToken($riderToken)->postJson('/api/v1/staff/attendance/check-in')->assertOk();

        $this->app['auth']->forgetGuards();
        $this->withToken($managerToken)->postJson("/api/v1/staff/orders/{$orderId}/assign-rider", [
            'rider_id' => $this->users['rider']->id,
        ])->assertOk()->assertJsonPath('data.status', 'dispatched');

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->users['rider']->id,
            'type' => 'order_assigned',
        ]);
    }

    public function test_inventory_recipe_deducts_when_order_marked_ready_and_triggers_low_stock(): void
    {
        $managerToken = $this->token('branch');

        $itemRes = $this->withToken($managerToken)->postJson('/api/v1/staff/inventory/items', [
            'name' => 'Chicken Patty',
            'category' => 'meat',
            'unit' => 'piece',
            'current_quantity' => 5,
            'minimum_quantity' => 4,
            'average_cost_per_unit' => 150,
        ])->assertCreated();

        $itemId = $itemRes->json('data.id');

        $this->withToken($managerToken)->postJson('/api/v1/staff/inventory/recipes', [
            'product_id' => $this->productId,
            'inventory_item_id' => $itemId,
            'quantity' => 2,
        ])->assertCreated();

        $orderId = DB::table('orders')->insertGetId([
            'unique_order_id' => 'ORD-INV-1',
            'restaurant_id' => $this->restaurantId,
            'branch_id' => $this->branchId,
            'order_type' => 'takeaway',
            'order_source' => 'mobile',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'order_status' => 'preparing',
            'subtotal' => 650, 'delivery_charges' => 0, 'total_amount' => 650,
            'delivery_name' => 'Sara', 'delivery_phone' => '03009876543',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $this->productId,
            'item_name_snapshot' => 'Zinger Burger',
            'price_snapshot' => 650,
            'quantity' => 1,
            'total_price' => 650,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->app['auth']->forgetGuards();
        $kitchenToken = $this->token('branch-kitchen');
        $this->withToken($kitchenToken)->patchJson("/api/v1/staff/orders/{$orderId}/status", [
            'status' => 'ready',
        ])->assertOk();

        // 5 - 2 = 3 (below minimum 4 -> low stock notification)
        $this->assertDatabaseHas('inventory_items', [
            'id' => $itemId,
            'current_quantity' => 3,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'inventory_item_id' => $itemId,
            'type' => 'order_deduction',
            'order_id' => $orderId,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->users['branch']->id,
            'type' => 'low_stock',
        ]);

        $this->app['auth']->forgetGuards();
        $this->withToken($managerToken)->getJson('/api/v1/staff/inventory/budget?month=2026-12')
            ->assertOk()
            ->assertJsonPath('data.low_stock_count', 1);
    }
}
