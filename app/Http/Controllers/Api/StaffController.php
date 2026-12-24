<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\InteractsWithStaff;
use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\StaffAttendance;
use App\Models\Table;
use App\Models\User;
use App\Services\OrderWorkflow;
use App\Support\BusinessDay;
use App\Support\WebsiteCache;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Role-based API for future staff apps (kitchen, rider, waiter, cashier,
 * branch manager, restaurant admin, super admin). One login, one token;
 * the user's Spatie role decides scope and allowed actions.
 */
class StaffController extends Controller
{
    use InteractsWithStaff;

    public function __construct(private OrderWorkflow $workflow) {}

    public function me(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        return $this->ok([
            'user' => $this->formatUser($user),
            'capabilities' => $this->capabilities($user),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $branch = $user->branch_id ? Branch::find($user->branch_id) : null;
        $today = $this->scopedOrders($user)->whereBetween('created_at', BusinessDay::range(BusinessDay::today()));
        $byStatus = (clone $today)
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status');
        // Unfinished orders count whatever their date: the kitchen is open past midnight.
        $live = $this->scopedOrders($user)
            ->unfinished()
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        $data = [
            'role' => $user->getRoleNames()->first(),
            'orders_today' => (clone $today)->count(),
            'by_status' => $byStatus,
            'pending' => (int) ($live['pending'] ?? 0),
            'in_kitchen' => (int) ($live['accepted'] ?? 0) + (int) ($live['preparing'] ?? 0),
            'preparing' => (int) ($live['preparing'] ?? 0),
            'ready' => (int) ($live['ready'] ?? 0),
            'dispatched' => (int) ($live['dispatched'] ?? 0),
            'delivered_today' => (int) ($byStatus['delivered'] ?? 0) + (int) ($byStatus['served'] ?? 0),
            'is_accepting_orders' => ! ($branch ?? Restaurant::find($user->restaurant_id))?->is_closed,
            'operating_hours' => ($branch?->opening_time && $branch?->closing_time)
                ? substr((string) $branch->opening_time, 0, 5) . ' - ' . substr((string) $branch->closing_time, 0, 5)
                : 'Hours not set',
        ];

        if ($user->hasAnyRole([...self::MANAGER_ROLES, 'branch-cashier'], 'web')) {
            $data['sales_today'] = (float) (clone $today)
                ->where('payment_status', 'paid')->sum('total_amount');
            $data['revenue_today'] = (float) (clone $today)
                ->completed()->sum('total_amount');
            $data['unpaid_total'] = (float) $this->scopedOrders($user)->awaitingPayment()->sum('total_amount');
        }

        if ($user->hasAnyRole(['waiter', ...self::MANAGER_ROLES], 'web')) {
            $tables = Table::query()
                ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
                ->get();
            $data['tables'] = [
                'total' => $tables->count(),
                'available' => $tables->where('status', 'available')->count(),
                'occupied' => $tables->where('status', 'occupied')->count(),
                'booked' => $tables->where('status', 'booked')->count(),
            ];
        }

        return $this->ok($data);
    }

    public function reports(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-cashier']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $period = $request->query('period', 'today');
        $day = Carbon::parse(BusinessDay::today());
        [$from, $to] = match ($period) {
            'yesterday' => [$day->copy()->subDay(), $day->copy()->subDay()],
            '7days' => [$day->copy()->subDays(6), $day],
            'month' => [$day->copy()->startOfMonth(), $day],
            default => [$day, $day],
        };
        [$from, $to] = [$from->toDateString(), $to->toDateString()];

        $orders = $this->scopedOrders($user)
            ->whereBetween('created_at', BusinessDay::range($from, $to))
            ->get(['id', 'order_status', 'payment_method', 'payment_status', 'total_amount']);

        $totalOrders = $orders->count();
        $successful = $orders->whereIn('order_status', Order::FINISHED);
        $cancelled = $orders->where('order_status', 'cancelled');
        $active = $orders->whereIn('order_status', ['pending', 'accepted', 'preparing', 'ready', 'dispatched']);

        $totalRevenue = (float) $successful->sum('total_amount');
        $successfulCount = $successful->count();
        $cancelledCount = $cancelled->count();
        $avgOrderValue = $successfulCount > 0 ? round($totalRevenue / $successfulCount, 2) : 0.0;
        $fulfilmentRate = $totalOrders > 0 ? round(($successfulCount / $totalOrders) * 100, 1) : 0.0;
        $cancellationRate = $totalOrders > 0 ? round(($cancelledCount / $totalOrders) * 100, 1) : 0.0;

        // Only completed sales, so the methods add up to the revenue above.
        $paymentBreakdown = $successful->groupBy(fn ($o) => $o->payment_status === 'unpaid' ? 'Not paid yet' : Order::METHOD_LABELS[$o->payment_method])
            ->map(fn ($group, $method) => [
                'method' => $method,
                'count' => $group->count(),
                'amount' => round((float) $group->sum('total_amount'), 2),
            ])
            ->values();

        return $this->ok([
            'period' => $period,
            'total_revenue' => round($totalRevenue, 2),
            'total_orders' => $totalOrders,
            'successful_orders' => $successfulCount,
            'cancelled_orders' => $cancelledCount,
            'active_orders' => $active->count(),
            'avg_order_value' => $avgOrderValue,
            'fulfilment_rate' => $fulfilmentRate,
            'cancellation_rate' => $cancellationRate,
            'payment_breakdown' => $paymentBreakdown,
        ]);
    }

    public function orders(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $request->validate(['date' => ['nullable', 'date_format:Y-m-d']]);

        $query = $this->scopedOrders($user)->with(['items', 'branch', 'table']);

        // Sensible default queues per role when no status filter is sent.
        if ($request->filled('status')) {
            $query->whereIn('order_status', explode(',', $request->query('status')));
        } elseif ($user->hasRole('branch-kitchen', 'web')) {
            $query->whereIn('order_status', ['accepted', 'preparing']);
        } elseif ($user->hasRole('rider', 'web')) {
            $query->where('order_status', 'dispatched');
        } elseif ($user->hasRole('waiter', 'web')) {
            $query->where('order_type', 'dine_in')
                ->where(fn ($q) => $q->unfinished()->orWhere(fn ($unpaid) => $unpaid->awaitingPayment()));
        }

        if ($request->filled('type')) {
            $query->where('order_type', $request->query('type'));
        }
        if ($request->filled('date')) {
            $query->whereBetween('created_at', BusinessDay::range($request->query('date')));
        }
        if ($request->filled('since')) {
            $query->where('updated_at', '>', $request->query('since'));
        }

        $orders = $query
            // Unfinished orders first, oldest on top; then finished ones, newest on top.
            ->orderByRaw("CASE WHEN order_status IN ('delivered','served','cancelled') THEN 1 ELSE 0 END")
            ->orderByRaw("CASE WHEN order_status IN ('delivered','served','cancelled') THEN NULL ELSE id END")
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return $this->ok([
            'server_time' => now()->toIso8601String(),
            'orders' => $orders->map(fn ($o) => $this->formatOrder($o))->values(),
        ]);
    }

    public function order(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $order = $this->scopedOrders($user)->with(['items', 'branch', 'table', 'area.city'])
            ->find($id);
        if (! $order) {
            return $this->fail('Order not found', 404);
        }

        return $this->ok($this->formatOrder($order, detailed: true));
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'status' => ['required', 'in:pending,accepted,preparing,ready,served,dispatched,delivered,cancelled'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $order = $this->scopedOrders($user)->find($id);
        if (! $order) {
            return $this->fail('Order not found', 404);
        }

        if (! $this->workflow->canMove($user, $order->order_status, $data['status'])) {
            return $this->fail(
                "Your role cannot move an order from {$order->order_status} to {$data['status']}.",
                403
            );
        }

        $this->workflow->move($order, $data['status'], $user, $data['note'] ?? null);

        return $this->ok($this->formatOrder($order->fresh(['items', 'branch', 'table'])));
    }

    public function assignRider(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-cashier']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate(['rider_id' => ['required', 'integer']]);
        $order = $this->scopedOrders($user)->find($id);
        if (! $order) {
            return $this->fail('Order not found', 404);
        }

        $this->workflow->assignRider($order, $data['rider_id'], $user);

        return $this->ok($this->formatOrder($order->fresh(['items', 'branch', 'table'])));
    }

    public function riders(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-cashier']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $riders = User::withRole('rider')
            ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
            ->when($user->restaurant_id, fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->get(['id', 'name', 'phone', 'branch_id', 'is_online', 'last_latitude', 'last_longitude', 'location_updated_at']);

        $checkedInIds = StaffAttendance::onDuty()->whereIn('user_id', $riders->pluck('id'))->pluck('user_id')->all();

        $mapped = $riders->map(function ($r) use ($checkedInIds) {
            $activeDeliveries = Order::where('rider_id', $r->id)
                ->where('order_status', 'dispatched')->count();
            $checkedIn = in_array($r->id, $checkedInIds, true);

            return [
                'id' => $r->id,
                'name' => $r->name,
                'phone' => $r->phone,
                'branch_id' => $r->branch_id,
                'is_online' => (bool) $r->is_online,
                'checked_in' => $checkedIn,
                'active_deliveries' => $activeDeliveries,
                'is_available' => $checkedIn && $activeDeliveries === 0,
                'latitude' => $r->last_latitude !== null ? (float) $r->last_latitude : null,
                'longitude' => $r->last_longitude !== null ? (float) $r->last_longitude : null,
                'location_updated_at' => optional($r->location_updated_at)?->toIso8601String(),
            ];
        });

        if ($request->boolean('available_only')) {
            $mapped = $mapped->filter(fn ($r) => $r['is_available']);
        }

        return $this->ok($mapped->values());
    }

    public function updateRiderLocation(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, ['rider']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'is_online' => ['sometimes', 'boolean'],
        ]);

        $user->forceFill([
            'last_latitude' => $data['latitude'],
            'last_longitude' => $data['longitude'],
            'location_updated_at' => now(),
            'is_online' => $data['is_online'] ?? true,
        ])->save();

        return $this->ok(['message' => 'Location updated']);
    }

    public function tables(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, ['waiter', 'branch-cashier', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $tables = Table::query()
            ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
            ->when($user->restaurant_id, fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->orderBy('table_name')
            ->get();

        return $this->ok($tables->map(fn ($t) => $this->formatTable($t))->values());
    }

    public function updateTableStatus(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, ['waiter', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'status' => ['required', 'in:available,occupied,booked'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $table = Table::query()
            ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
            ->find($id);
        if (! $table) {
            return $this->fail('Table not found', 404);
        }

        $table->fill([
            'status' => $data['status'],
            'waiter_id' => $data['status'] === 'available' ? null : $user->id,
            'customer_name' => $data['status'] === 'available' ? null : ($data['customer_name'] ?? $table->customer_name),
            'customer_phone' => $data['status'] === 'available' ? null : ($data['customer_phone'] ?? $table->customer_phone),
            'note' => $data['note'] ?? $table->note,
            'last_booked_at' => $data['status'] === 'available' ? $table->last_booked_at : now(),
        ])->save();

        return $this->ok($this->formatTable($table->fresh()));
    }

    /** Menu for waiter/cashier order-taking. */
    public function menu(Request $request): JsonResponse
    {
        $user = $this->staffUser($request);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $restaurantId = $user->restaurant_id
            ?? Branch::find($user->branch_id)?->restaurant_id;

        $categories = Category::where('restaurant_id', $restaurantId)
            ->available()->orderBy('sort_order')->get(['id', 'name', 'image']);
        $products = Product::with(['addons:id,product_id,name,price', 'soldOutBranches:id'])
            ->where('restaurant_id', $restaurantId)
            // Sold-out products stay listed so staff can switch them back on.
            ->whereHas('category', fn ($q) => $q->available())
            ->inMenuOrder()->get();

        return $this->ok([
            'categories' => $categories,
            'products' => $products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'description' => $p->description,
                'price' => (float) $p->price,
                'image' => $p->image ? asset('public/restaurant_images/product/'.$p->image) : null,
                'category_id' => $p->category_id,
                'is_available' => $p->is_available && ! $p->isSoldOutAt($user->branch_id),
                'variants' => is_array($p->variants) ? array_values($p->variants) : [],
                'options' => is_array($p->options) ? array_values($p->options) : [],
                'addons' => collect($p->addons)->map(fn ($a) => [
                    'id' => $a->id, 'name' => $a->name, 'price' => (float) $a->price,
                ])->values(),
            ])->values(),
        ]);
    }

    public function updateProductAvailability(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, ['branch-kitchen', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate(['is_available' => ['required', 'boolean']]);

        $restaurantId = $user->restaurant_id ?? Branch::find($user->branch_id)?->restaurant_id;
        $product = Product::where('restaurant_id', $restaurantId)->find($id);
        if (! $product) {
            return $this->fail('Product not found', 404);
        }

        $product->setAvailable($data['is_available'], $user->branch_id);

        return $this->ok(['id' => $product->id, 'is_available' => $product->is_available && ! $product->isSoldOutAt($user->branch_id)]);
    }

    /** Create a dine-in / takeaway order from waiter or cashier app. */
    public function createOrder(Request $request, OrderController $orders): JsonResponse
    {
        $user = $this->staffUser($request, ['waiter', 'branch-cashier', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $branch = $this->workingBranch($request);
        $request->validate([
            'order_type' => ['required', 'in:dine_in,takeaway,pickup'],
            'table_id' => ['required_if:order_type,dine_in', 'nullable', Rule::exists('tables', 'id')->where('branch_id', $branch->id)],
            'delivery_name' => ['nullable', 'string', 'max:120'],
            'delivery_phone' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
        ], ['table_id.required_if' => 'Select a table for dine-in orders']);

        $order = $orders->storeForStaff($user, $branch, $request->all());

        return response()->json([
            'success' => true,
            'status' => 'success',
            'order_id' => $order->unique_order_id,
            'total' => number_format((float) $order->total_amount, 2),
            'data' => $this->formatOrder($order->fresh(['items', 'branch', 'table'])),
        ], 201);
    }

    public function collectPayment(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, ['branch-cashier', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'method' => ['nullable', 'in:cash,card,cod,online'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
        ]);

        $order = $this->scopedOrders($user)->find($id);
        if (! $order) {
            return $this->fail('Order not found', 404);
        }

        $this->workflow->collectPayment($order, $user, $data['method'] ?? 'cash', isset($data['amount']) ? (float) $data['amount'] : null);

        return $this->ok($this->formatOrder($order->fresh(['items', 'branch', 'table'])));
    }

    public function updateBranchAvailability(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'is_closed' => ['required', 'boolean'],
            'close_reason' => ['nullable', 'string', 'max:255'],
        ]);

        // The owner's switch is for the whole store; staff of a branch close their own branch only.
        $branch = ! $user->branch_id && empty($data['branch_id']) ? Restaurant::find($user->restaurant_id) : Branch::query()
            ->when($user->restaurant_id, fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->find($user->branch_id ?? $data['branch_id'] ?? null);
        if (! $branch) {
            return $this->fail('Branch not found', 404);
        }

        $branch->forceFill([
            'is_closed' => $data['is_closed'],
            'close_reason' => $data['is_closed'] ? ($data['close_reason'] ?? null) : null,
        ])->save();
        WebsiteCache::clearHomepage($branch->restaurant_id ?? $branch->id);

        return $this->ok([
            'id' => $branch->id,
            'name' => $branch->name,
            'is_closed' => (bool) $branch->is_closed,
            'close_reason' => $branch->close_reason,
        ]);
    }

    // ------------------------------------------------------------------

    private function scopedOrders(User $user)
    {
        $query = Order::query();

        if ($user->hasRole('super-admin', 'web')) {
            return $query;
        }
        if ($user->hasRole('rider', 'web')) {
            return $query->where('rider_id', $user->id);
        }
        if ($user->hasRole('Restaurant', 'web') && $user->restaurant_id) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }
        if ($user->branch_id) {
            return $query->where('branch_id', $user->branch_id);
        }
        if ($user->restaurant_id) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }

        // Staff account not linked to any branch/restaurant: see nothing.
        return $query->whereRaw('1 = 0');
    }

    private function capabilities(User $user): array
    {
        $caps = ['view_orders', 'view_dashboard', 'view_menu', 'check_in', 'view_notifications'];
        if ($user->hasAnyRole(self::MANAGER_ROLES, 'web')) {
            $caps = array_merge($caps, [
                'manage_orders', 'assign_rider', 'collect_payment',
                'manage_tables', 'toggle_products', 'toggle_branch',
                'create_order', 'view_riders', 'view_sales',
                'view_present_now', 'attendance_report', 'manage_inventory', 'view_inventory',
            ]);
        }
        if ($user->hasRole('branch-kitchen', 'web')) {
            $caps = array_merge($caps, ['kitchen_queue', 'toggle_products', 'view_present_now', 'view_inventory', 'record_wastage']);
        }
        if ($user->hasRole('rider', 'web')) {
            $caps = array_merge($caps, ['my_deliveries', 'share_location', 'mark_delivered']);
        }
        if ($user->hasRole('waiter', 'web')) {
            $caps = array_merge($caps, ['manage_tables', 'create_order', 'mark_served']);
        }
        if ($user->hasRole('branch-cashier', 'web')) {
            $caps = array_merge($caps, ['accept_orders', 'assign_rider', 'view_riders', 'collect_payment', 'create_order', 'view_sales', 'view_present_now']);
        }

        return array_values(array_unique($caps));
    }

    private function formatUser(User $user): array
    {
        $branch = $user->branch_id ? Branch::find($user->branch_id) : null;
        $restaurant = $user->restaurant_id
            ? Restaurant::find($user->restaurant_id)
            : ($branch?->restaurant_id ? Restaurant::find($branch->restaurant_id) : null);

        $hours = ($branch?->opening_time && $branch?->closing_time)
            ? substr((string) $branch->opening_time, 0, 5) . ' - ' . substr((string) $branch->closing_time, 0, 5)
            : (($restaurant?->opening_time && $restaurant?->closing_time)
                ? substr((string) $restaurant->opening_time, 0, 5) . ' - ' . substr((string) $restaurant->closing_time, 0, 5)
                : 'Hours not set');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'roles' => $user->getRoleNames()->values(),
            'restaurant_id' => $user->restaurant_id ?? $restaurant?->id,
            'restaurant_name' => $restaurant?->name ?? 'The Stove Club',
            'branch_id' => $user->branch_id,
            'branch_name' => $branch?->name,
            // Owners have no branch of their own and pick one when taking an order.
            'branches' => $this->branchChoices()->map->only(['id', 'name'])->values(),
            'branch_phone' => $branch?->phone ?? $restaurant?->phone,
            'branch_address' => $branch?->address ?? $restaurant?->address,
            'operating_hours' => $hours,
            'is_closed' => (bool) ($branch?->is_closed ?? $restaurant?->is_closed ?? false),
            'is_online' => (bool) $user->is_online,
        ];
    }

    private function formatOrder(Order $order, bool $detailed = false): array
    {
        $data = [
            'id' => $order->id,
            'order_id' => $order->unique_order_id,
            'status' => $order->order_status,
            'order_type' => $order->order_type,
            'order_source' => $order->order_source,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'subtotal' => (float) $order->subtotal,
            'delivery_charges' => (float) $order->delivery_charges,
            'total' => (float) $order->total_amount,
            'customer_name' => $order->delivery_name,
            'customer_phone' => $order->delivery_phone,
            'address' => $order->full_address ?? $order->delivery_address,
            'note' => $order->note,
            'branch_id' => $order->branch_id,
            'branch_name' => $order->branch?->name,
            'table_id' => $order->table_id,
            'table_name' => $order->table?->table_name,
            'rider_id' => $order->rider_id,
            'rider_name' => $order->rider_name,
            'waiter_id' => $order->waiter_id,
            'created_at' => $order->created_at?->timezone(BusinessDay::TZ)->format('d M Y, h:i A'),
            'updated_at' => optional($order->updated_at)?->toIso8601String(),
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $item->item_name_snapshot,
                'price' => (float) $item->price_snapshot,
                'quantity' => (int) $item->quantity,
                'total_price' => (float) $item->total_price,
                'variant' => $item->variant,
                'option' => $item->option,
                'addons' => $item->addons,
                'instructions' => $item->instructions,
            ])->values(),
        ];

        if ($detailed) {
            $data['history'] = DB::table('order_status_histories')
                ->where('order_id', $order->id)
                ->orderBy('created_at')
                ->get(['from_status', 'to_status', 'note', 'created_at']);
        }

        return $data;
    }

    private function formatTable(Table $table): array
    {
        return [
            'id' => $table->id,
            'table_name' => $table->table_name,
            'seats' => $table->seats,
            'status' => $table->status,
            'branch_id' => $table->branch_id,
            'waiter_id' => $table->waiter_id,
            'customer_name' => $table->customer_name,
            'customer_phone' => $table->customer_phone,
            'note' => $table->note,
        ];
    }
}
