<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffApiTest extends TestCase
{
    use RefreshDatabase;

    private string $restaurantId;

    private int $branchId;

    private int $productId;

    private int $tableId;

    private array $users = [];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00:00', 'Asia/Karachi')->utc());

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
            'restaurant_id' => $this->restaurantId, 'name' => 'Karahi', 'status' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->productId = DB::table('products')->insertGetId([
            'restaurant_id' => $this->restaurantId, 'category_id' => $categoryId,
            'name' => 'Chicken Karahi', 'slug' => 'chicken-karahi', 'price' => 1000,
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
        $this->tableId = DB::table('tables')->insertGetId([
            'restaurant_id' => $this->restaurantId, 'branch_id' => $this->branchId,
            'table_name' => 'T1', 'seats' => 4, 'status' => 'available',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        foreach (['branch-kitchen', 'rider', 'waiter', 'branch-cashier', 'branch'] as $role) {
            $user = User::create([
                'name' => ucfirst($role), 'email' => $role.'@example.com',
                'password' => 'password123', 'status' => 'active',
            ]);
            $user->forceFill([
                'restaurant_id' => $this->restaurantId,
                'branch_id' => $this->branchId,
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

    private function makeOrder(string $status, array $extra = []): int
    {
        return DB::table('orders')->insertGetId(array_merge([
            'unique_order_id' => 'ORD-'.strtoupper(Str::random(6)),
            'restaurant_id' => $this->restaurantId,
            'branch_id' => $this->branchId,
            'order_type' => 'delivery',
            'order_source' => 'mobile',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'order_status' => $status,
            'subtotal' => 1000, 'delivery_charges' => 150, 'total_amount' => 1150,
            'delivery_name' => 'Customer', 'delivery_phone' => '03001234567',
            'created_at' => now(), 'updated_at' => now(),
        ], $extra));
    }

    private function token(string $role): string
    {
        return $this->users[$role]->createToken('test')->plainTextToken;
    }

    public function test_kitchen_queue_and_transitions_are_role_limited(): void
    {
        $orderId = $this->makeOrder('accepted');
        $token = $this->token('branch-kitchen');

        $this->withToken($token)->getJson('/api/v1/staff/orders')
            ->assertOk()->assertJsonPath('data.orders.0.id', $orderId);

        $this->withToken($token)
            ->patchJson("/api/v1/staff/orders/{$orderId}/status", ['status' => 'preparing'])
            ->assertOk()->assertJsonPath('data.status', 'preparing');

        // Kitchen cannot jump straight to delivered.
        $this->withToken($token)
            ->patchJson("/api/v1/staff/orders/{$orderId}/status", ['status' => 'delivered'])
            ->assertForbidden();

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $orderId, 'to_status' => 'preparing',
        ]);
    }

    public function test_rider_sees_only_own_deliveries_and_shares_location(): void
    {
        $mine = $this->makeOrder('dispatched', ['rider_id' => $this->users['rider']->id]);
        $this->makeOrder('dispatched', ['rider_id' => 9999]);
        $token = $this->token('rider');

        $response = $this->withToken($token)->getJson('/api/v1/staff/orders')->assertOk();
        $this->assertCount(1, $response->json('data.orders'));

        $this->withToken($token)->postJson('/api/v1/staff/rider/location', [
            'latitude' => 24.92, 'longitude' => 67.09,
        ])->assertOk();

        $this->withToken($token)
            ->patchJson("/api/v1/staff/orders/{$mine}/status", ['status' => 'delivered'])
            ->assertOk()->assertJsonPath('data.payment_status', 'paid');
    }

    public function test_waiter_tables_and_dine_in_order(): void
    {
        $token = $this->token('waiter');

        $this->withToken($token)->getJson('/api/v1/staff/tables')
            ->assertOk()->assertJsonPath('data.0.table_name', 'T1');

        $this->withToken($token)->postJson('/api/v1/staff/orders', [
            'order_type' => 'dine_in',
            'table_id' => $this->tableId,
            'items' => [[
                'product_id' => $this->productId, 'name' => 'x', 'price' => 1,
                'qty' => 1, 'variant' => null, 'option' => null, 'addons' => '[]',
            ]],
        ])->assertCreated();

        // Server-side pricing applies to staff orders too.
        $this->assertDatabaseHas('orders', [
            'order_type' => 'dine_in', 'table_id' => $this->tableId, 'total_amount' => 1000,
        ]);
        $this->assertDatabaseHas('tables', ['id' => $this->tableId, 'status' => 'occupied']);
    }

    public function test_cashier_accepts_and_collects_and_manager_assigns_rider(): void
    {
        $orderId = $this->makeOrder('pending');
        $cashier = $this->token('branch-cashier');

        $this->withToken($cashier)
            ->patchJson("/api/v1/staff/orders/{$orderId}/status", ['status' => 'accepted'])
            ->assertOk();

        DB::table('orders')->where('id', $orderId)->update(['order_status' => 'ready']);
        $this->app['auth']->forgetGuards();
        $manager = $this->token('branch');
        $this->withToken($manager)->postJson("/api/v1/staff/orders/{$orderId}/assign-rider", [
            'rider_id' => $this->users['rider']->id,
        ])->assertOk()->assertJsonPath('data.status', 'dispatched');

        $this->app['auth']->forgetGuards();
        $this->withToken($cashier)
            ->postJson("/api/v1/staff/orders/{$orderId}/collect-payment", ['method' => 'cash'])
            ->assertOk()->assertJsonPath('data.payment_status', 'paid');
    }

    public function test_staff_menu_lists_products(): void
    {
        $this->withToken($this->token('branch'))->getJson('/api/v1/staff/menu')
            ->assertOk()
            ->assertJsonPath('data.products.0.name', 'Chicken Karahi')
            ->assertJsonPath('data.products.0.addons', []);
    }

    public function test_sold_out_product_stays_on_the_staff_menu(): void
    {
        DB::table('products')->where('id', $this->productId)->update(['is_available' => 0]);

        $this->withToken($this->token('branch'))->getJson('/api/v1/staff/menu')
            ->assertOk()
            ->assertJsonPath('data.products.0.id', $this->productId)
            ->assertJsonPath('data.products.0.is_available', false);
    }

    public function test_orders_can_be_filtered_by_date_and_newest_finished_come_first(): void
    {
        $old = $this->makeOrder('delivered', ['created_at' => now()->subDays(2)]);
        $new = $this->makeOrder('delivered');
        $active = $this->makeOrder('pending', ['created_at' => now()->subDay()]);
        $token = $this->token('branch');
        $all = '/api/v1/staff/orders?status=pending,delivered';

        $ids = fn (string $url) => array_column($this->withToken($token)->getJson($url)->assertOk()->json('data.orders'), 'id');
        $this->assertSame([$active, $new, $old], $ids($all));
        $this->assertSame([$old], $ids($all.'&date='.now()->subDays(2)->toDateString()));
        $this->withToken($token)->getJson($all.'&date=nonsense')->assertStatus(422);
    }

    public function test_dashboard_counts_unfinished_orders_from_before_midnight(): void
    {
        $this->makeOrder('pending', ['created_at' => now()->subDay()]);
        $this->makeOrder('delivered', ['created_at' => now()->subDay()]);

        $this->withToken($this->token('branch'))->getJson('/api/v1/staff/dashboard')
            ->assertOk()
            ->assertJsonPath('data.pending', 1)
            ->assertJsonPath('data.delivered_today', 0)
            ->assertJsonPath('data.orders_today', 0);
    }

    public function test_order_time_is_karachi_time_for_every_source(): void
    {
        $this->makeOrder('pending', ['order_source' => 'mobile', 'created_at' => '2026-12-21 06:30:00']);
        $this->makeOrder('pending', ['order_source' => 'website', 'created_at' => '2026-12-21 06:45:00']);

        $orders = $this->withToken($this->token('branch'))->getJson('/api/v1/staff/orders')->json('data.orders');
        $times = array_column($orders, 'created_at', 'order_source');
        $this->assertSame('21 Dec 2026, 11:30 AM', $times['mobile']);
        $this->assertSame('21 Dec 2026, 11:45 AM', $times['website']);
    }

    public function test_customers_cannot_use_staff_api(): void
    {
        $customer = User::create([
            'name' => 'Customer', 'email' => 'c@example.com',
            'password' => 'password123', 'status' => 'active',
        ]);
        $customer->assignRole('user');

        $this->withToken($customer->createToken('t')->plainTextToken)
            ->getJson('/api/v1/staff/orders')->assertForbidden();
    }
}
