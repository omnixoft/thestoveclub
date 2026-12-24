<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Stripe\ApiRequestor;
use Stripe\HttpClient\ClientInterface;
use Tests\TestCase;

/** One test per problem of the QA report of 24 December 2026 (the ids F1, O1, M1, A1... are the report's). */
class QaReportFixesTest extends TestCase
{
    use RefreshDatabase;

    private string $restaurantId;

    private int $main;

    private int $second;

    private int $dish;

    private int $area;

    private int $table;

    private array $staff = [];

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-24 21:00', 'Asia/Karachi')->utc());

        $row = fn (string $table, array $data) => DB::table($table)->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        $this->restaurantId = (string) Str::uuid();
        DB::table('restaurants')->insert(['id' => $this->restaurantId, 'name' => 'The Stove Club', 'slug' => 'tsc', 'status' => 'active', 'phone' => '0311']);
        $mine = ['restaurant_id' => $this->restaurantId];
        $city = $row('cities', $mine + ['name' => 'Karachi']);
        $this->area = $row('areas', $mine + ['city_id' => $city, 'name' => 'Gulshan']);
        $row('restaurant_areas', $mine + ['area_id' => $this->area, 'delivery_fee' => 150, 'duration' => '30']);
        foreach (['main', 'second'] as $name) {
            $this->$name = $row('branches', $mine + ['city_id' => $city, 'name' => ucfirst($name), 'area_id' => json_encode([$this->area]), 'opening_time' => '00:00:00', 'closing_time' => '23:59:59']);
        }
        $category = $row('categories', $mine + ['name' => 'Karahi', 'status' => 1]);
        $this->dish = $row('products', $mine + ['category_id' => $category, 'name' => 'Karahi', 'slug' => 'karahi', 'price' => 1000, 'is_available' => 1, 'variants' => json_encode([['name' => 'Half', 'price' => 600]])]);
        $this->table = $row('tables', $mine + ['branch_id' => $this->main, 'table_name' => 'T1', 'status' => 'available']);

        foreach (['Restaurant', 'branch', 'branch-cashier', 'branch-kitchen', 'waiter', 'rider'] as $role) {
            Role::create(['name' => $role]);
            $this->staff[$role] = User::factory()->create([
                'name' => $role, 'status' => 'active', 'restaurant_id' => $this->restaurantId,
                'branch_id' => $role === 'Restaurant' ? null : $this->main,
            ]);
            $this->staff[$role]->assignRole($role);
        }
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function order(array $data = []): Order
    {
        $order = Order::forceCreate($data + [
            'unique_order_id' => 'ORD-'.Str::random(6), 'restaurant_id' => $this->restaurantId, 'branch_id' => $this->main,
            'order_type' => 'delivery', 'order_source' => 'website', 'payment_method' => 'cod', 'payment_status' => 'unpaid',
            'order_status' => 'pending', 'subtotal' => 1000, 'total_amount' => 1000, 'delivery_name' => 'Ali', 'delivery_phone' => '03001234567',
        ]);
        $order->items()->create(['product_id' => $this->dish, 'item_name_snapshot' => 'Karahi', 'price_snapshot' => $order->subtotal, 'quantity' => 1, 'total_price' => $order->subtotal, 'variant' => '{"name":"Half","price":600}']);

        return $order;
    }

    private function buy(array $data = [], array $item = [])
    {
        return $this->postJson('/orders/store', $data + [
            'restaurant_id' => $this->restaurantId, 'delivery_name' => 'Ali', 'delivery_phone' => '0300 1234567', 'fulladdress' => 'House 1',
            'order_type' => 'delivery', 'area_id' => $this->area, 'branch_id' => $this->main, 'payment_method' => 'cod',
            'items' => [$item + ['product_id' => $this->dish, 'qty' => 1, 'variant' => null, 'option' => null, 'addons' => '[]']],
        ]);
    }

    private function app(string $role, string $method, string $path, array $data = [])
    {
        $this->app['auth']->forgetGuards();

        return $this->actingAs($this->staff[$role], 'sanctum')->json($method, "/api/v1/staff/$path", $data);
    }

    private function web(string $role): static
    {
        $this->app['auth']->forgetGuards();

        return $this->actingAs($this->staff[$role], 'web');
    }

    private function saveDish(array $data)
    {
        return $this->web('Restaurant')->postJson('/Product/store', $data + [
            'category_id' => DB::table('categories')->value('id'), 'name' => 'New', 'price' => 500, 'veg_nonveg' => 'veg', 'is_available' => 1,
            'image' => UploadedFile::fake()->image('a.png'),
        ]);
    }

    public function test_f1_prices_must_be_real(): void
    {
        foreach ([['price' => -500], ['price' => 0], ['price' => 1000000], ['variant_name' => ['Half'], 'variant_price' => [null]], ['variant_name' => ['Half'], 'variant_price' => [-5]], ['addon_name' => ['X'], 'addon_price' => [-5]], ['category_id' => 999]] as $bad) {
            $this->saveDish($bad)->assertOk()->assertJsonStructure(['errors']);
        }
        $this->assertSame(1, Product::count());

        DB::table('products')->update(['price' => -500]);
        $this->buy()->assertStatus(422);
        $this->assertSame(0, Order::count());
    }

    private function fakeStripe(string $status): object
    {
        config(['services.stripe.secret' => 'sk_test_fake']);
        $fake = new class($status) implements ClientInterface
        {
            public array $calls = [];

            public function __construct(private string $status) {}

            public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
            {
                $this->calls[] = basename($absUrl);

                return [json_encode(['id' => 'pi_1', 'object' => 'payment_intent', 'status' => $this->status]), 200, []];
            }
        };
        ApiRequestor::setHttpClient($fake);

        return $fake;
    }

    public function test_f2_card_payment_saves_the_order_and_can_be_refunded(): void
    {
        $stripe = $this->fakeStripe('succeeded');
        $this->buy(['payment_method' => 'stripe', 'stripe_token' => 'tok_1'])->assertOk();
        $order = Order::sole();
        $this->assertSame(['paid', 'pending'], [$order->payment_status, $order->order_status]);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'success', 'transaction_id' => 'pi_1', 'amount' => 1150]);

        $this->web('Restaurant')->postJson("/orders/{$order->id}/refund", ['reason' => 'Wrong dish'])->assertOk();
        $this->assertSame(['refunded', 'cancelled'], [$order->fresh()->payment_status, $order->fresh()->order_status]);
        $this->assertSame(['payment_intents', 'refunds'], $stripe->calls);
        $this->web('Restaurant')->postJson("/orders/{$order->id}/refund", ['reason' => 'Again'])->assertStatus(422);
    }

    public function test_f2_an_unfinished_card_payment_is_not_a_paid_order(): void
    {
        $this->fakeStripe('requires_action');
        $this->buy(['payment_method' => 'stripe', 'stripe_token' => 'tok_1'])->assertStatus(422);
        $this->assertDatabaseHas('orders', ['payment_status' => 'unpaid', 'order_status' => 'cancelled']);
    }

    public function test_f3_f4_f5_f12_every_report_shows_the_same_sales(): void
    {
        $this->order(['order_status' => 'delivered', 'payment_status' => 'paid', 'total_amount' => 1000]);
        $this->order(['order_status' => 'served', 'order_type' => 'dine_in', 'payment_method' => 'Cash', 'payment_status' => 'paid', 'total_amount' => 500]);
        $this->order(['order_status' => 'served', 'order_type' => 'dine_in', 'total_amount' => 700]);
        $this->order(['order_status' => 'delivered', 'payment_method' => 'other', 'payment_status' => 'paid', 'total_amount' => 250]);
        $this->order(['order_status' => 'cancelled', 'total_amount' => 300]);
        $this->order(['order_status' => 'pending', 'total_amount' => 400]);
        // 1 AM belongs to the evening before it.
        $this->order(['order_status' => 'delivered', 'payment_status' => 'paid', 'total_amount' => 2000, 'created_at' => Carbon::parse('2026-12-25 01:00', 'Asia/Karachi')->utc()]);
        $this->order(['order_status' => 'delivered', 'payment_status' => 'paid', 'total_amount' => 9000, 'created_at' => now()->subDays(45)]);

        $stats = fn (string $query = '') => $this->web('Restaurant')->get("/revenue$query")->assertOk()->viewData('stats');
        Carbon::setTestNow(Carbon::parse('2026-12-25 01:30', 'Asia/Karachi')->utc());

        $today = $stats('?from_date=2026-12-24&to_date=2026-12-24');
        $this->assertEquals(4450, $today['today_sale']);
        $this->assertEquals(4450, $today['total_revenue']);
        $this->assertEquals(700, $today['unpaid_amount']);
        $this->assertEquals(4450, $today['by_method']->sum() + $today['unpaid_amount']);
        $this->assertEquals(0, $stats('?from_date=2026-12-25&to_date=2026-12-25')['total_revenue']);
        $this->assertEquals(13450, $stats('?from_date=2026-10-01&to_date=2026-12-24')['total_revenue']);
        $this->assertEquals(13450, $this->web('Restaurant')->get('/dashboard/restaurant')->viewData('total_revenue'));
        $this->assertEquals(4450, $this->web('branch')->get('/dashboard/branch')->viewData('today_sale'));

        $report = $this->app('branch', 'GET', 'reports')->json('data');
        $this->assertEquals(4450, $report['total_revenue']);
        $this->assertEquals(4450, collect($report['payment_breakdown'])->sum('amount'));
        $this->assertEquals(4450, $this->app('branch', 'GET', 'dashboard')->json('data.revenue_today'));
    }

    public function test_f13_the_pdf_gets_the_chosen_filters(): void
    {
        $this->web('Restaurant')->get("/revenue?branch_id={$this->second}&from_date=2026-12-01")
            ->assertSee('/revenue/pdf?branch_id='.$this->second, false);
        $this->web('Restaurant')->get("/revenue/pdf?branch_id={$this->second}&from_date=2026-12-01")->assertOk();
    }

    public function test_f6_only_the_full_bill_marks_an_order_paid(): void
    {
        $order = $this->order(['order_type' => 'takeaway', 'order_status' => 'ready']);
        $collect = fn (array $data, Order $o) => $this->app('branch-cashier', 'POST', "orders/{$o->id}/collect-payment", $data);

        $collect(['amount' => 1], $order)->assertStatus(422);
        $collect(['amount' => 0], $order)->assertStatus(422);
        $collect([], $this->order(['order_status' => 'cancelled']))->assertStatus(422);
        $collect(['method' => 'card', 'amount' => 1000], $order)->assertOk();
        $this->assertSame(['paid', 'card'], [$order->fresh()->payment_status, $order->fresh()->payment_method]);
        $collect([], $order->fresh())->assertStatus(422);
    }

    public function test_f7_o10_a_table_is_free_only_after_every_bill_is_paid(): void
    {
        $place = fn () => $this->app('waiter', 'POST', 'orders', ['order_type' => 'dine_in', 'table_id' => $this->table, 'items' => [['product_id' => $this->dish, 'qty' => 1]]])->assertCreated()->json('data.id');
        $status = fn () => DB::table('tables')->value('status');
        [$a, $b] = [$place(), $place()];

        $this->app('branch', 'PATCH', "orders/$a/status", ['status' => 'ready'])->assertOk();
        $this->app('waiter', 'PATCH', "orders/$a/status", ['status' => 'served'])->assertOk();
        $this->assertContains($a, array_column($this->app('waiter', 'GET', 'orders')->json('data.orders'), 'id'));
        $this->app('branch-cashier', 'POST', "orders/$a/collect-payment")->assertOk();
        $this->assertSame('occupied', $status());
        $this->web('branch')->postJson("/orders/update-status/$b", ['status' => 'cancelled'])->assertOk();
        $this->assertSame('available', $status());
    }

    public function test_f8_web_status_changes_follow_the_rules_and_are_recorded(): void
    {
        $order = $this->order(['order_status' => 'delivered', 'payment_status' => 'paid']);
        foreach (['pending', 'cancelled'] as $to) {
            $this->web('Restaurant')->postJson("/orders/update-status/{$order->id}", ['status' => $to])->assertStatus(422);
        }
        $paid = $this->order(['payment_status' => 'paid']);
        $this->web('branch')->postJson("/orders/update-status/{$paid->id}", ['status' => 'cancelled'])->assertOk();
        $this->assertSame('refunded', $paid->fresh()->payment_status);
        $this->assertDatabaseHas('order_status_histories', ['order_id' => $paid->id, 'to_status' => 'cancelled', 'changed_by' => $this->staff['branch']->id]);
    }

    public function test_f9_f16_counter_prices_come_from_the_menu(): void
    {
        $sell = fn (array $data = []) => $this->web('branch-cashier')->postJson('/orders/pos/store', $data + ['payment_method' => 'card', 'cart' => [['product_id' => $this->dish, 'price' => 1, 'qty' => 2, 'variant' => 'Half']]]);

        $sell()->assertOk()->assertJsonPath('order_data.total_amount', '1200.00');
        $this->assertNotNull(Order::sole()->unique_order_id);
        $this->assertSame(1, Payment::count());
        $sell(['order_type' => 'delivery'])->assertStatus(422);
        $sell(['order_type' => 'delivery', 'payment_method' => 'cod', 'customer_name' => 'A', 'customer_phone' => '1', 'customer_address' => 'B', 'area_id' => $this->area])
            ->assertOk()->assertJsonPath('order_data.total_amount', '1350.00')->assertJsonPath('order_data.payment_status', 'unpaid');
    }

    public function test_f10_a_shift_may_run_past_midnight_and_salary_is_never_negative(): void
    {
        $this->web('branch')->postJson('/staff/store', ['name' => 'Cook', 'email' => 'cook@x.test', 'password' => 'password123', 'role' => 'branch-kitchen', 'salary_amount' => 200, 'salary_type' => 'hourly'])->assertJsonStructure(['success']);
        $this->staff['branch-kitchen'] = User::where('email', 'cook@x.test')->sole();
        $this->app('branch-kitchen', 'POST', 'attendance/check-in')->assertOk();
        Carbon::setTestNow(Carbon::parse('2026-12-25 02:00', 'Asia/Karachi')->utc());
        $this->assertSame(1, $this->app('branch', 'GET', 'attendance/present-now')->json('data.total_present'));
        $id = $this->app('branch-kitchen', 'POST', 'attendance/check-out')->assertOk()->json('data.id');

        $pay = fn () => collect($this->app('branch', 'GET', 'attendance/report')->json('data.staff'))->firstWhere('name', 'Cook')['estimated_payable'];
        $this->assertEquals(1000, $pay());
        $this->app('branch', 'PATCH', "attendance/$id", ['status' => 'present', 'note' => 'x', 'check_in_at' => '2026-12-24 20:00', 'check_out_at' => '2026-12-24 10:00'])->assertStatus(422);
        $this->app('branch', 'GET', 'attendance/report?month=abc')->assertStatus(422);
    }

    public function test_f14_stock_follows_the_order_whatever_screen_is_used(): void
    {
        $item = $this->app('Restaurant', 'POST', 'inventory/items', ['name' => 'Chicken', 'category' => 'meat', 'unit' => 'kg', 'current_quantity' => 10, 'minimum_quantity' => 1])->json('data.id');
        $this->assertSame('Chicken', $this->app('branch', 'GET', 'inventory/items')->json('data.0.name'));
        $this->app('branch', 'POST', 'inventory/recipes', ['product_id' => $this->dish, 'inventory_item_id' => $item, 'variant_name' => 'Half', 'quantity' => 0.5])->assertCreated();
        $left = fn () => (float) DB::table('inventory_items')->value('current_quantity');

        $order = $this->order();
        $this->web('branch')->postJson("/orders/update-status/{$order->id}", ['status' => 'ready'])->assertOk();
        $this->assertSame(9.5, $left());
        $this->web('branch')->postJson("/orders/update-status/{$order->id}", ['status' => 'cancelled'])->assertOk();
        $this->assertSame(10.0, $left());
        $this->web('branch')->postJson('/orders/update-status/'.$this->order()->id, ['status' => 'delivered'])->assertOk();
        $this->assertSame(9.5, $left());
        $this->web('branch-cashier')->postJson('/orders/pos/store', ['cart' => [['product_id' => $this->dish, 'qty' => 1, 'variant' => 'Half']]])->assertOk();
        $this->assertSame(9.0, $left());
        $this->app('branch-kitchen', 'POST', 'inventory/movements', ['inventory_item_id' => $item, 'type' => 'wastage', 'quantity' => 1000])->assertStatus(422);
        $this->assertSame(9.0, $left());

        $line = $this->app('branch', 'GET', 'inventory/recipes')->json('data.0.id');
        $this->app('branch-kitchen', 'DELETE', "inventory/recipes/$line")->assertForbidden();
        $this->app('branch', 'DELETE', "inventory/recipes/$line")->assertOk();
        $this->app('branch', 'GET', 'inventory/recipes')->assertJsonPath('data', []);
    }

    public function test_f15_areas_without_a_fee_are_refused_and_receipts_show_the_real_fee(): void
    {
        $noFee = DB::table('areas')->insertGetId(['restaurant_id' => $this->restaurantId, 'city_id' => 1, 'name' => 'Far']);
        $this->buy(['area_id' => $noFee])->assertStatus(422);
        $free = $this->order(['area_id' => $this->area, 'delivery_charges' => 0]);
        $this->web('branch')->getJson("/orders/{$free->id}/details")->assertJsonPath('order_data.delivery_fee', '0.00');
    }

    public function test_o1_o2_every_order_type_can_be_placed(): void
    {
        foreach (['pickup', 'dine_in'] as $type) {
            $this->buy(['order_type' => $type, 'fulladdress' => '', 'area_id' => ''])->assertOk();
        }
        $this->postJson('/api/v1/orders', ['order_type' => 'pickup', 'branch_id' => $this->main, 'delivery_name' => 'A', 'delivery_phone' => '+92 300 7654321', 'fulladdress' => '', 'items' => [['product_id' => $this->dish, 'qty' => 1]]])
            ->assertOk()->assertJsonPath('success', true);
        $this->buy(['fulladdress' => ''])->assertStatus(422);
        $this->buy(['order_type' => 'banana'])->assertStatus(422);
        $this->buy(['order_type' => 'pickup', 'branch_id' => 999])->assertStatus(422);

        foreach (['takeaway', 'pickup'] as $type) {
            $this->app('branch-cashier', 'POST', 'orders', ['order_type' => $type, 'items' => [['product_id' => $this->dish, 'qty' => 1]]])->assertCreated();
        }
    }

    public function test_o3_o9_riders_are_assigned_the_same_way_on_web_and_app(): void
    {
        $order = $this->order(['order_status' => 'ready']);
        $this->app('branch-cashier', 'PATCH', "orders/{$order->id}/status", ['status' => 'dispatched'])->assertStatus(422);
        $this->web('Restaurant')->get('/orders')->assertOk()->assertSee('<option value="'.$this->staff['rider']->id.'"', false);
        $this->web('Restaurant')->postJson('/assign-rider', ['order_id' => $order->id, 'rider_id' => $this->staff['rider']->id])->assertOk();
        $this->assertSame($order->id, $this->app('rider', 'GET', 'orders')->json('data.orders.0.id'));
        $this->assertSame(1, count($this->app('branch-cashier', 'GET', 'riders')->assertOk()->json('data')));
        $done = $this->order(['order_status' => 'delivered']);
        $this->web('branch')->postJson('/assign-rider', ['order_id' => $done->id, 'rider_id' => $this->staff['rider']->id])->assertStatus(422);
    }

    public function test_o4_staff_hear_about_new_orders(): void
    {
        $this->buy()->assertOk();
        $this->assertDatabaseHas('notifications', ['user_id' => $this->staff['branch-cashier']->id, 'type' => 'new_order']);
        $this->web('branch')->getJson('/api/restaurant/check-new-orders')->assertJsonPath('count', 1)->assertJsonPath('orders.0.id', Order::sole()->id);
    }

    public function test_o6_o11_a_closed_store_stops_customers_but_not_staff(): void
    {
        $this->web('Restaurant')->postJson('/restaurant/availability', ['is_closed' => 1])->assertOk();
        $this->buy()->assertStatus(422);
        $this->app('branch-cashier', 'POST', 'orders', ['order_type' => 'pickup', 'items' => [['product_id' => $this->dish, 'qty' => 1]]])->assertCreated();
    }

    public function test_o7_repeats_bad_numbers_and_huge_cash_orders_are_refused(): void
    {
        $this->buy()->assertOk();
        $this->buy()->assertStatus(422);
        $this->buy(['delivery_phone' => 'abc'])->assertStatus(422);
        $this->buy([], ['qty' => 50])->assertOk();
        $this->buy(['items' => array_fill(0, 2, ['product_id' => $this->dish, 'qty' => 50])])->assertStatus(422);
        $this->assertSame(2, Order::count());
    }

    public function test_o12_checkout_takes_no_reviews(): void
    {
        $this->buy(['rating' => 99, 'review_comment' => 'x'])->assertOk();
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_m1_add_ons_reach_customers_and_survive_an_edit(): void
    {
        $this->saveDish(['name' => 'Platter', 'addon_name' => ['Raita', 'Naan'], 'addon_price' => [80, 50]])->assertJsonStructure(['success']);
        $dish = Product::where('name', 'Platter')->sole();
        $shown = fn () => collect($this->getJson('/api/v1/home')->json('data.products'))->firstWhere('name', 'Platter')['addons'];
        $this->assertSame(['Raita', 'Naan'], array_column($shown(), 'name'));
        $this->web('Restaurant')->get("/restaurant/product/{$dish->id}/edit")->assertSee('Raita');

        $raita = $shown()[0]['id'];
        $this->saveDish(['edit_id' => $dish->id, 'name' => 'Platter', 'addon_id' => [$raita], 'addon_name' => ['Raita'], 'addon_price' => [90]])->assertJsonStructure(['success']);
        $this->assertEquals([['id' => $raita, 'name' => 'Raita', 'price' => 90]], $shown());
        $this->buy([], ['product_id' => $dish->id, 'addons' => json_encode([['id' => $raita, 'price' => 0]])])->assertOk();
        $this->assertDatabaseHas('orders', ['subtotal' => 590]);
    }

    public function test_m2_a_section_with_dishes_is_never_deleted(): void
    {
        $category = DB::table('categories')->value('id');
        $this->web('Restaurant')->get("/Category/delete/$category")->assertStatus(405);
        $this->web('Restaurant')->deleteJson("/Category/delete/$category")->assertStatus(422);
        $this->order(['order_status' => 'delivered']);
        $this->web('Restaurant')->deleteJson("/Product/delete/{$this->dish}")->assertOk();
        $this->buy()->assertStatus(422);
        $this->web('Restaurant')->getJson('/orders/advanced', ['X-Requested-With' => 'XMLHttpRequest'])->assertJsonPath('catRevenue.0.label', 'Karahi');
    }

    public function test_m3_m6_sub_categories_order_and_empty_sections(): void
    {
        $category = DB::table('categories')->value('id');
        $this->web('Restaurant')->postJson('/Subcategory/store', ['name' => 'Desi', 'category_id' => $category])->assertJsonStructure(['success']);
        $sub = DB::table('subcategories')->value('id');
        $this->saveDish(['name' => 'Aloo', 'subcategory_id' => $sub, 'sort_order' => 5])->assertJsonStructure(['success']);
        $this->web('Restaurant')->postJson('/Category/store', ['name' => 'Empty'])->assertJsonStructure(['success']);

        $this->get('/menu')->assertSee('Desi')->assertSeeInOrder(['Karahi', 'Aloo'])->assertDontSee('>Empty<', false)->assertSee('from Rs. 600');
        $this->assertSame(['Karahi'], array_column($this->getJson('/api/v1/home')->json('data.categories'), 'name'));
        DB::table('categories')->update(['status' => 0]);
        $this->buy()->assertStatus(422);
    }

    public function test_m4_m5_sold_out_is_per_branch_and_shows_at_once(): void
    {
        $this->get('/menu')->assertSee('Rs. 600');
        $this->app('branch', 'PATCH', "products/{$this->dish}/availability", ['is_available' => false])->assertOk()->assertJsonPath('data.is_available', false);
        $this->buy(['order_type' => 'pickup'])->assertStatus(422);
        $this->get('/menu')->assertSee('Rs. 600');
        $this->buy(['order_type' => 'pickup', 'branch_id' => $this->second])->assertOk();

        DB::table('branch_sold_out')->insert(['branch_id' => $this->second, 'product_id' => $this->dish]);
        $this->app('branch', 'PATCH', "products/{$this->dish}/availability", ['is_available' => false]);
        $this->get('/menu')->assertDontSee('Rs. 600');
    }

    public function test_a1_customer_text_is_escaped_on_the_order_board(): void
    {
        $view = file_get_contents(resource_path('views/restourent/order/index.blade.php'));
        $this->assertDoesNotMatchRegularExpression('/\$\{d\.(delivery_(name|phone|address)|area|branch|payment)/', $view);
    }

    public function test_a2_a_phone_number_does_not_open_somebodys_orders(): void
    {
        $this->order();
        $this->getJson('/api/v1/orders?phone=03001234567')->assertStatus(405);
        $spy = User::factory()->create(['phone' => '03001234567']);
        $this->actingAs($spy, 'sanctum')->getJson('/api/v1/my-orders')->assertOk()->assertJsonPath('data', []);
    }

    public function test_a3_a_manager_stays_in_their_own_branch(): void
    {
        $this->web('branch')->postJson("/branches/{$this->second}/toggle-close", ['is_closed' => 1])->assertForbidden();
        $this->web('branch')->get("/branches/{$this->second}")->assertForbidden();
        $this->web('branch')->get('/integrations')->assertForbidden();
        $this->web('branch')->postJson('/restaurant/availability', ['is_closed' => 1])->assertForbidden();
        $this->app('branch', 'PATCH', 'branch/availability', ['branch_id' => $this->second, 'is_closed' => true])->assertOk();
        $this->assertEquals(0, DB::table('branches')->where('id', $this->second)->value('is_closed'));

        $this->web('Restaurant')->postJson('/update-integrations', ['stripe_secret' => 'sk_secret_1'])->assertOk();
        $this->web('Restaurant')->postJson('/update-integrations', ['stripe_key' => 'pk_1'])->assertOk();
        $this->web('Restaurant')->get('/integrations')->assertDontSee('sk_secret_1');
        $this->assertSame('sk_secret_1', \App\Models\RestaurantIntegration::sole()->stripe_secret);
    }

    public function test_a4_the_owner_can_add_staff_and_tables_and_use_the_counter(): void
    {
        $staff = ['name' => 'R', 'email' => 'r@x.test', 'password' => 'password123', 'role' => 'rider'];
        $this->web('Restaurant')->postJson('/staff/store', $staff)->assertStatus(422);
        $this->assertDatabaseMissing('users', ['email' => 'r@x.test']);
        $this->web('Restaurant')->postJson('/staff/store', $staff + ['branch_id' => $this->second])->assertJsonStructure(['success']);
        $this->web('Restaurant')->postJson('/tables/store', ['table_name' => 'A', 'branch_id' => $this->second])->assertJsonStructure(['success']);
        $this->web('Restaurant')->postJson('/tables/store', ['table_name' => 'A', 'branch_id' => $this->second])->assertJsonStructure(['errors']);
        $this->web('Restaurant')->postJson('/orders/pos/store', ['branch_id' => $this->second, 'cart' => [['product_id' => $this->dish, 'qty' => 1]]])->assertOk();
        $this->web('Restaurant')->get('/orders')->assertSee(route('index.Staff'))->assertSee(route('table.index'));
    }

    public function test_a6_removing_a_branch_keeps_its_history(): void
    {
        $order = $this->order(['order_status' => 'delivered']);
        $this->web('Restaurant')->deleteJson('/cities/delete/'.DB::table('cities')->value('id'))->assertStatus(422);
        $this->web('Restaurant')->deleteJson("/areas/delete/{$this->area}")->assertStatus(422);
        $this->web('Restaurant')->deleteJson("/branches/delete/{$this->main}")->assertOk();
        $this->assertSame('Main', $order->fresh()->branch->name);
        $this->assertSame('inactive', $this->staff['waiter']->fresh()->status);
    }

    public function test_a8_super_admin_sees_orders_and_can_edit_a_role(): void
    {
        $this->order(['order_status' => 'delivered']);
        Role::create(['name' => 'super-admin', 'condition_dashboards' => 1]);
        $this->staff['super-admin'] = User::factory()->create(['status' => 'active']);
        $this->staff['super-admin']->assignRole('super-admin');
        $this->assertCount(1, $this->web('super-admin')->get('/orders')->viewData('completedOrders'));
        $this->assertEquals(1000, $this->web('super-admin')->get('/revenue')->viewData('stats')['total_revenue']);
        $role = Role::where('name', 'Restaurant')->sole();
        $role->forceFill(['condition_dashboards' => 2])->save();
        $this->web('super-admin')->postJson('/Role/store', ['edit_id' => $role->id, 'name' => 'Restaurant', 'condition_dashboards' => 2])->assertJsonStructure(['success']);
    }

    public function test_sizes_saved_by_the_admin_form_reach_the_apps_as_numbers(): void
    {
        $this->saveDish(['name' => 'Mandi', 'variant_name' => ['Half', 'Full'], 'variant_price' => ['1700', '3100']])->assertJsonStructure(['success']);

        foreach ([$this->app('waiter', 'GET', 'menu'), $this->getJson('/api/v1/home')] as $menu) {
            $size = collect($menu->json('data.products'))->firstWhere('name', 'Mandi')['variants'][0];
            $this->assertSame('Half', $size['name']);
            $this->assertIsNotString($size['price']);
        }
        $id = Product::where('name', 'Mandi')->value('id');
        $this->app('branch-cashier', 'POST', 'orders', ['order_type' => 'takeaway', 'items' => [['product_id' => $id, 'qty' => 1, 'variant' => ['name' => 'Full', 'price' => 1]]]])
            ->assertCreated()->assertJsonPath('data.total', 3100);
    }

    public function test_remove_takes_the_whole_line_out_of_the_cart(): void
    {
        $this->postJson('/cart/add', ['id' => $this->dish, 'name' => 'Karahi', 'price' => 1000, 'quantity' => 3, 'restaurant_id' => $this->restaurantId])->assertJsonPath('cartCount', 3);
        $this->postJson('/cart/update-quantity', ['id' => "{$this->dish}__", 'action' => 'remove', 'restaurant_id' => $this->restaurantId])->assertOk();
        $this->getJson("/cart/count?restaurant_id={$this->restaurantId}")->assertJsonPath('count', 0);
    }
}
