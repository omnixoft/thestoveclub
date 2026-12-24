<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Order;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** Opens every screen once, so a broken view or query fails here and not on the live site. */
class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_PAGES = [
        '/', '/menu', '/about', '/contact', '/checkout', '/Customer/login', '/Customer/register',
        '/login', '/register', '/forgot-password', '/reset-password/token', '/cart/count', '/cart/details',
        '/get-all-areas-coords', '/get-areas/1', '/get-delivery-fee/1',
    ];

    private const MANAGER_PAGES = [
        '/Categories', '/Product', '/Product/create', '/restaurant/product/{product}/edit', '/Subcategory',
        '/abandoned_carts', '/api/restaurant/check-new-orders', '/areas', '/branches',
        '/branches/{branch}', '/cities', '/delivery-areas', '/get-products', '/orders',
        '/orders/Area', '/orders/advanced', '/orders/pos', '/orders/{order}/details',
        '/orders/{order}/print-data', '/printer-settings', '/profile', '/restaurant/show/analytics/{restaurant}',
        '/revenue', '/revenue/pdf', '/reviews', '/staff', '/tables',
        '/top-selling-products',
    ];

    private const ADMIN_PAGES = [
        '/admin/dashboard', '/Banners', '/Plan', '/Subscriptions', '/User', '/User/create', '/User/edit/{user}',
        '/permission', '/roles', '/role/permission/1', '/restaurant/show/analytics/{restaurant}', '/profile',
    ];

    public static function screens(): array
    {
        return [
            'guest' => [null, self::PUBLIC_PAGES],
            'restaurant owner' => ['Restaurant', ['/dashboard/restaurant', '/integrations', '/theme-settings', ...self::MANAGER_PAGES]],
            'branch manager' => ['branch', ['/dashboard/branch', ...self::MANAGER_PAGES]],
            'super admin' => ['super-admin', ['/orders', '/orders/pos', '/revenue', '/orders/advanced', '/orders/Area', '/staff', '/tables', '/reviews', ...self::ADMIN_PAGES]],
        ];
    }

    #[DataProvider('screens')]
    public function test_every_page_opens(?string $role, array $pages): void
    {
        $this->seed(DatabaseSeeder::class);

        $restaurant = Restaurant::firstOrFail();
        $branch = Branch::where('restaurant_id', $restaurant->id)->firstOrFail();
        $order = Order::forceCreate([
            'restaurant_id' => $restaurant->id, 'branch_id' => $branch->id, 'order_type' => 'delivery',
            'order_source' => 'website', 'payment_method' => 'cod', 'subtotal' => 100, 'total_amount' => 100,
        ]);

        if ($role) {
            Role::findOrCreate($role, 'web');
            $user = User::factory()->create([
                'restaurant_id' => $role === 'super-admin' ? null : $restaurant->id,
                'branch_id' => $role === 'branch' ? $branch->id : null,
            ]);
            $user->assignRole($role);
            $this->actingAs($user);
        }

        // checkout redirects home when the cart is empty
        $this->withSession(['cart_'.$restaurant->id => [['id' => 1, 'name' => 'Dish', 'price' => 100, 'quantity' => 1, 'image' => null, 'restaurant_id' => $restaurant->id]]]);

        $broken = [];
        foreach ($pages as $page) {
            $url = strtr($page, [
                '{restaurant}' => $restaurant->id, '{branch}' => $branch->id, '{order}' => $order->id,
                '{product}' => Product::where('restaurant_id', $restaurant->id)->value('id'), '{user}' => $user->id ?? '',
            ]);
            $response = $this->get($url);
            if ($response->getStatusCode() !== 200) {
                $broken[] = "$page => {$response->getStatusCode()} ".str($response->exception?->getMessage())->limit(200);
            }
            if ($dir = getenv('DUMP_PAGES')) {
                file_put_contents($dir.'/'.($role ?? 'guest').preg_replace('/\W+/', '_', $page).'.html', $response->getContent());
            }
        }

        $this->assertSame([], $broken);
    }
}
