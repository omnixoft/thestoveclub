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
