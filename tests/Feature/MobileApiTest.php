<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class MobileApiTest extends TestCase
{
    use RefreshDatabase;

    private string $restaurantId;

    private int $productId;

    private int $areaId;

    private int $branchId;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00:00', 'Asia/Karachi')->utc());

        $this->restaurantId = (string) Str::uuid();
        DB::table('restaurants')->insert([
            'id' => $this->restaurantId,
            'name' => 'The Stove Club',
            'slug' => 'the-stove-club',
            'status' => 'active',
            'opening_time' => '00:00:00',
            'closing_time' => '23:59:59',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $categoryId = DB::table('categories')->insertGetId([
            'restaurant_id' => $this->restaurantId,
            'name' => 'Karahi',
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->productId = DB::table('products')->insertGetId([
            'restaurant_id' => $this->restaurantId,
            'category_id' => $categoryId,
            'name' => 'Chicken Karahi',
            'slug' => 'chicken-karahi',
            'price' => 1000,
            'is_available' => 1,
            'variants' => json_encode([['name' => 'Half', 'price' => 600]]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cityId = DB::table('cities')->insertGetId([
            'restaurant_id' => $this->restaurantId,
            'name' => 'Karachi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->areaId = DB::table('areas')->insertGetId([
            'city_id' => $cityId,
            'restaurant_id' => $this->restaurantId,
            'name' => 'Gulshan',
            'latitude' => 24.92,
            'longitude' => 67.09,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('restaurant_areas')->insert([
            'restaurant_id' => $this->restaurantId,
            'area_id' => $this->areaId,
            'delivery_fee' => 150,
            'duration' => '30-45 Mins',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->branchId = DB::table('branches')->insertGetId([
            'restaurant_id' => $this->restaurantId,
            'area_id' => json_encode([(string) $this->areaId]),
            'city_id' => $cityId,
            'name' => 'Main Branch',
            'opening_time' => '00:00:00',
            'closing_time' => '23:59:59',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_orders_cannot_be_looked_up_by_phone_number(): void
    {
        $this->getJson('/api/v1/areas-coords')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Gulshan');

        $this->getJson('/api/v1/orders?phone=03001234567')->assertStatus(405);
    }

    public function test_opening_time_without_leading_zero_is_understood(): void
    {
        DB::table('branches')->update(['opening_time' => '9:00', 'closing_time' => '02:00']);

        foreach (['17:47' => true, '01:30' => true, '08:59' => false, '02:01' => false] as $time => $open) {
            Carbon::setTestNow(Carbon::parse("2026-12-23 $time:00", 'Asia/Karachi')->utc());
            $this->getJson('/api/v1/restaurant')->assertJsonPath('data.is_accepting_orders', $open);
        }
    }

    public function test_order_totals_are_recalculated_on_the_server(): void
    {
        // Client tries to pay Rs. 1 for a Rs. 600 variant + Rs. 150 delivery.
        $response = $this->postJson('/api/v1/orders', [
            'restaurant_id' => $this->restaurantId,
            'delivery_name' => 'Test Customer',
            'delivery_phone' => '03001234567',
            'fulladdress' => 'Block 6, Gulshan',
            'order_type' => 'delivery',
            'area_id' => $this->areaId,
            'branch_id' => $this->branchId,
            'payment_method' => 'cod',
            'subtotal' => 1,
            'delivery_fee' => 0,
            'grand_total' => 1,
            'items' => [[
                'product_id' => $this->productId,
                'name' => 'Forged Name',
                'price' => 1,
                'qty' => 2,
                'variant' => json_encode(['name' => 'Half', 'price' => 1]),
                'option' => null,
                'addons' => '[]',
            ]],
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('orders', [
            'subtotal' => 1200,
            'delivery_charges' => 150,
            'total_amount' => 1350,
            'order_source' => 'mobile',
        ]);
        $this->assertDatabaseHas('order_items', [
            'item_name_snapshot' => 'Chicken Karahi',
            'price_snapshot' => 600,
        ]);
    }

    public function test_customer_can_register_login_and_manage_addresses(): void
    {
        $register = $this->postJson('/api/v1/auth/register', [
            'name' => 'Ayesha',
            'email' => 'ayesha@example.com',
            'phone' => '03001234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertCreated();

        $token = $register->json('data.token');
        $this->assertNotEmpty($token);

        $this->withToken($token)->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'ayesha@example.com');

        $this->withToken($token)->postJson('/api/v1/addresses', [
            'label' => 'Home',
            'name' => 'Ayesha',
            'phone' => '03001234567',
            'area_id' => $this->areaId,
            'address' => 'Block 6, Gulshan',
            'is_default' => true,
        ])->assertCreated();

        $this->withToken($token)->getJson('/api/v1/addresses')
            ->assertOk()
            ->assertJsonPath('data.0.label', 'Home');

        $this->postJson('/api/v1/auth/login', [
            'email' => 'ayesha@example.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonPath('success', true);
    }
}
