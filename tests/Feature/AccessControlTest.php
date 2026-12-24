<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role, ?string $restaurantId = null): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->forceFill(['restaurant_id' => $restaurantId])->save();
        $user->assignRole($role);

        return $user;
    }

    private function order(string $restaurantId): Order
    {
        \App\Models\Restaurant::forceCreate(['id' => $restaurantId, 'name' => 'Other', 'slug' => 'other']);

        return Order::forceCreate([
            'restaurant_id' => $restaurantId, 'order_type' => 'delivery', 'order_source' => 'website',
            'payment_method' => 'cod', 'subtotal' => 100, 'total_amount' => 100,
        ]);
    }

    public function test_guests_and_customers_cannot_reach_the_back_office(): void
    {
        foreach (['/orders', '/staff', '/revenue', '/reviews', '/abandoned_carts', '/orders/1/details', '/get-products'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->actingAs($this->userWithRole('user'));

        foreach (['/orders', '/staff', '/revenue', '/reviews', '/abandoned_carts', '/orders/1/details', '/get-products'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_a_restaurant_cannot_touch_another_restaurants_order(): void
    {
        $order = $this->order((string) Str::uuid());
        $this->actingAs($this->userWithRole('Restaurant', (string) Str::uuid()));

        $this->postJson("/orders/update-status/{$order->id}", ['status' => 'cancelled'])->assertNotFound();
        $this->getJson("/orders/{$order->id}/details")->assertNotFound();
        $this->assertNotSame('cancelled', $order->fresh()->order_status);
    }

    public function test_owner_sees_only_their_own_orders_in_the_advanced_report(): void
    {
        $order = $this->order((string) Str::uuid());
        $ajax = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->actingAs($this->userWithRole('Restaurant', $order->restaurant_id));
        $this->getJson('/orders/advanced', $ajax)->assertOk()->assertJsonPath('totalOrders', 1);

        $this->actingAs($this->userWithRole('Restaurant', (string) Str::uuid()));
        $this->getJson('/orders/advanced', $ajax)->assertOk()->assertJsonPath('totalOrders', 0);
    }

    public function test_counter_orders_are_totalled_on_the_server_and_stay_in_their_restaurant(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $branch = \App\Models\Branch::firstOrFail();
        $product = \App\Models\Product::where('restaurant_id', $branch->restaurant_id)->firstOrFail();
        $manager = $this->userWithRole('branch', $branch->restaurant_id);
        $manager->forceFill(['branch_id' => $branch->id])->save();
        $foreign = $this->order((string) Str::uuid());
        $this->actingAs($manager);

        $cart = [['product_id' => $product->id, 'name' => $product->name, 'price' => 500, 'qty' => 2]];
        // The browser says Rs. 500, but the dish costs what the menu says.
        $product->forceFill(['price' => 800, 'variants' => null])->save();
        $this->postJson('/orders/pos/store', ['total_amount' => 1, 'cart' => $cart])->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseHas('orders', ['branch_id' => $branch->id, 'total_amount' => 1600, 'payment_status' => 'paid']);

        // An old order can never be overwritten from the counter.
        $this->postJson('/orders/pos/store', ['edit_id' => $foreign->id, 'cart' => $cart])->assertOk();
        $this->assertEquals(100, $foreign->fresh()->total_amount);
    }

    public function test_staff_screen_cannot_create_a_super_admin(): void
    {
        Role::findOrCreate('super-admin', 'web');
        $this->actingAs($this->userWithRole('Restaurant', (string) Str::uuid()));

        $this->postJson('/staff/store', [
            'name' => 'Sneaky', 'email' => 'sneaky@example.com', 'password' => 'password123', 'role' => 'super-admin',
        ])->assertJsonStructure(['errors' => ['role']]);

        $this->assertDatabaseMissing('users', ['email' => 'sneaky@example.com']);
    }
}
