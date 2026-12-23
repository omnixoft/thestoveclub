<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\InteractsWithStaff;
use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController;
use App\Models\Branch;
use App\Models\Category;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\StaffAttendance;
use App\Models\StockMovement;
use App\Models\Table;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Role-based API for future staff apps (kitchen, rider, waiter, cashier,
 * branch manager, restaurant admin, super admin). One login, one token;
 * the user's Spatie role decides scope and allowed actions.
 */
class StaffController extends Controller
{
    use InteractsWithStaff;

    /** Allowed order-status transitions per role: from => [to, ...] */
    private const TRANSITIONS = [
        'branch-kitchen' => [
            'accepted' => ['preparing'],
            'preparing' => ['ready'],
        ],
        'rider' => [
            'dispatched' => ['delivered'],
        ],
        'waiter' => [
            'ready' => ['served'],
        ],
        'branch-cashier' => [
            'pending' => ['accepted', 'cancelled'],
            'ready' => ['dispatched', 'delivered'],
        ],
    ];

    private const MANAGER_ROLES = ['super-admin', 'Restaurant', 'branch'];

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
        $today = $this->scopedOrders($user)->whereDate('created_at', today());
        $byStatus = (clone $today)
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        $data = [
            'role' => $user->getRoleNames()->first(),
            'orders_today' => (clone $today)->count(),
            'by_status' => $byStatus,
            'pending' => (int) ($byStatus['pending'] ?? 0),
            'in_kitchen' => (int) ($byStatus['accepted'] ?? 0) + (int) ($byStatus['preparing'] ?? 0),
            'preparing' => (int) ($byStatus['preparing'] ?? 0),
            'ready' => (int) ($byStatus['ready'] ?? 0),
            'dispatched' => (int) ($byStatus['dispatched'] ?? 0),
            'delivered_today' => (int) ($byStatus['delivered'] ?? 0) + (int) ($byStatus['served'] ?? 0),
            'is_accepting_orders' => !(bool) ($branch?->is_closed ?? false),
            'operating_hours' => ($branch?->opening_time && $branch?->closing_time)
                ? substr((string) $branch->opening_time, 0, 5) . ' - ' . substr((string) $branch->closing_time, 0, 5)
                : 'Hours not set',
        ];

        if ($user->hasAnyRole([...self::MANAGER_ROLES, 'branch-cashier'], 'web')) {
            $data['sales_today'] = (float) (clone $today)
                ->where('payment_status', 'paid')->sum('total_amount');
            $data['revenue_today'] = (float) (clone $today)
                ->whereIn('order_status', ['delivered', 'served'])->sum('total_amount');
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
        $start = match ($period) {
            'yesterday' => today()->subDay()->startOfDay(),
            '7days' => today()->subDays(6)->startOfDay(),
            'month' => today()->startOfMonth(),
            default => today()->startOfDay(),
        };
        $end = $period === 'yesterday' ? today()->subDay()->endOfDay() : now();

        $orders = $this->scopedOrders($user)
            ->whereBetween('created_at', [$start, $end])
            ->get(['id', 'order_status', 'payment_method', 'payment_status', 'total_amount']);

        $totalOrders = $orders->count();
        $successful = $orders->whereIn('order_status', ['delivered', 'served']);
        $cancelled = $orders->where('order_status', 'cancelled');
        $active = $orders->whereIn('order_status', ['pending', 'accepted', 'preparing', 'ready', 'dispatched']);

        $totalRevenue = (float) $successful->sum('total_amount');
        $successfulCount = $successful->count();
        $cancelledCount = $cancelled->count();
        $avgOrderValue = $successfulCount > 0 ? round($totalRevenue / $successfulCount, 2) : 0.0;
        $fulfilmentRate = $totalOrders > 0 ? round(($successfulCount / $totalOrders) * 100, 1) : 0.0;
        $cancellationRate = $totalOrders > 0 ? round(($cancelledCount / $totalOrders) * 100, 1) : 0.0;

        $paymentBreakdown = $orders->groupBy(fn ($o) => strtolower((string) ($o->payment_method ?: 'cod')))
            ->map(fn ($group, $method) => [
                'method' => strtoupper($method),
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
                ->whereNotIn('order_status', ['served', 'delivered', 'cancelled']);
        }

        if ($request->filled('type')) {
            $query->where('order_type', $request->query('type'));
        }
        if ($request->filled('since')) {
            $query->where('updated_at', '>', $request->query('since'));
        }

        $orders = $query
            ->orderByRaw("CASE WHEN order_status IN ('pending','accepted','preparing') THEN 0 ELSE 1 END")
            ->orderBy('created_at')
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
        if (!$order) {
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
        if (!$order) {
            return $this->fail('Order not found', 404);
        }

        if (!$this->canTransition($user, $order->order_status, $data['status'])) {
            return $this->fail(
                "Your role cannot move an order from {$order->order_status} to {$data['status']}.",
                403
            );
        }

        $this->applyStatus($order, $data['status'], $user, $data['note'] ?? null);

        return $this->ok($this->formatOrder($order->fresh(['items', 'branch', 'table'])));
    }

    public function assignRider(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate(['rider_id' => ['required', 'integer', 'exists:users,id']]);

        $order = $this->scopedOrders($user)->find($id);
        if (!$order) {
            return $this->fail('Order not found', 404);
        }

        $rider = User::role('rider', 'web')->find($data['rider_id']);
        if (!$rider || ($user->branch_id && $rider->branch_id && $rider->branch_id !== $user->branch_id)) {
            return $this->fail('Rider not found in your branch', 422);
        }

        if (Schema::hasTable('staff_attendances')) {
            $branchHasAttendanceToday = StaffAttendance::whereDate('attendance_date', now()->toDateString())
                ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
                ->exists();

            if ($branchHasAttendanceToday) {
                $riderCheckedIn = StaffAttendance::where('user_id', $rider->id)
                    ->whereDate('attendance_date', now()->toDateString())
                    ->whereNotNull('check_in_at')
                    ->whereNull('check_out_at')
                    ->exists();
                if (!$riderCheckedIn) {
                    return $this->fail('Selected rider is not checked in today', 422);
                }

                $busy = Order::where('rider_id', $rider->id)
                    ->where('order_status', 'dispatched')
                    ->where('id', '!=', $order->id)
                    ->exists();
                if ($busy) {
                    return $this->fail('Selected rider is already on an active delivery', 422);
                }
            }
        }

        $order->rider_id = $rider->id;
        $order->rider_name = $rider->name;
        $order->save();

        if ($order->order_status === 'ready') {
            $this->applyStatus($order, 'dispatched', $user, 'Rider assigned');
        }

        $this->notifyUser(
            $rider->id,
            'order_assigned',
            'New Delivery Assigned',
            "Order {$order->unique_order_id} has been assigned to you.",
            ['order_id' => $order->id, 'unique_order_id' => $order->unique_order_id]
        );

        return $this->ok($this->formatOrder($order->fresh(['items', 'branch', 'table'])));
    }

    public function riders(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $riders = User::role('rider', 'web')
            ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
            ->when($user->restaurant_id, fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->get(['id', 'name', 'phone', 'branch_id', 'is_online', 'last_latitude', 'last_longitude', 'location_updated_at']);

        $checkedInIds = Schema::hasTable('staff_attendances')
            ? StaffAttendance::whereIn('user_id', $riders->pluck('id'))
                ->whereDate('attendance_date', now()->toDateString())
                ->whereNotNull('check_in_at')
                ->whereNull('check_out_at')
                ->pluck('user_id')
                ->all()
            : [];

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
        if (!$table) {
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
        $products = Product::with('addons:id,product_id,name,price')
            ->where('restaurant_id', $restaurantId)
            ->availableForSale()->orderBy('name')->get();

        return $this->ok([
            'categories' => $categories,
            'products' => $products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'description' => $p->description,
                'price' => (float) $p->price,
                'image' => $p->image ? asset('public/restaurant_images/product/' . $p->image) : null,
                'category_id' => $p->category_id,
                'is_available' => (bool) $p->is_available,
                'variants' => is_array($p->variants) ? array_values($p->variants) : [],
                'options' => is_array($p->options) ? array_values($p->options) : [],
                'addons' => $p->addons->map(fn ($a) => [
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
        if (!$product) {
            return $this->fail('Product not found', 404);
        }

        $product->is_available = $data['is_available'];
        $product->save();

        return $this->ok(['id' => $product->id, 'is_available' => (bool) $product->is_available]);
    }

    /** Create a dine-in / takeaway order from waiter or cashier app. */
    public function createOrder(Request $request, OrderController $orderController): JsonResponse
    {
        $user = $this->staffUser($request, ['waiter', 'branch-cashier', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'order_type' => ['required', 'in:dine_in,takeaway,pickup'],
            'table_id' => ['nullable', 'integer', 'exists:tables,id'],
            'delivery_name' => ['nullable', 'string', 'max:120'],
            'delivery_phone' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        $branch = Branch::find($user->branch_id);
        $restaurantId = $user->restaurant_id ?? $branch?->restaurant_id;
        if (!$branch || !$restaurantId) {
            return $this->fail('Your account is not linked to a branch', 422);
        }

        if ($data['order_type'] === 'dine_in' && empty($data['table_id'])) {
            return $this->fail('Select a table for dine-in orders', 422);
        }

        $request->merge([
            'restaurant_id' => $restaurantId,
            'branch_id' => $branch->id,
            'delivery_name' => $data['delivery_name'] ?? 'Walk-in Customer',
            'delivery_phone' => $data['delivery_phone'] ?? '-',
            'fulladdress' => $data['order_type'] === 'dine_in' ? 'Dine-in' : 'Takeaway',
            'payment_method' => 'cod',
            'order_source' => 'offline',
            'subtotal' => 0,
            'delivery_fee' => 0,
            'grand_total' => 0,
        ]);

        $response = $orderController->store($request);
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        $payload = $response->getData(true);
        $order = Order::where('unique_order_id', $payload['order_id'] ?? null)->first();
        if ($order) {
            $order->forceFill([
                'table_id' => $data['table_id'] ?? null,
                'waiter_id' => $user->hasRole('waiter', 'web') ? $user->id : $order->waiter_id,
                'cashier_id' => $user->hasRole('branch-cashier', 'web') ? $user->id : $order->cashier_id,
                'order_status' => 'accepted',
            ])->save();
            $this->recordHistory($order, 'pending', 'accepted', $user, 'Staff order created');

            if (!empty($data['table_id'])) {
                Table::whereKey($data['table_id'])->update([
                    'status' => 'occupied',
                    'waiter_id' => $user->id,
                    'last_booked_at' => now(),
                ]);
            }
        }

        return response()->json(array_merge(['success' => true], $payload), 201);
    }

    public function collectPayment(Request $request, int $id): JsonResponse
    {
        $user = $this->staffUser($request, ['branch-cashier', ...self::MANAGER_ROLES]);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'method' => ['nullable', 'in:cash,card,cod,online'],
            'amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $order = $this->scopedOrders($user)->find($id);
        if (!$order) {
            return $this->fail('Order not found', 404);
        }

        DB::transaction(function () use ($order, $data, $user) {
            $order->payment_status = 'paid';
            $order->cashier_id = $order->cashier_id ?? $user->id;
            $order->save();

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'restaurant_id' => $order->restaurant_id,
                    'branch_id' => $order->branch_id,
                    'amount' => $data['amount'] ?? $order->total_amount,
                    'method' => ($data['method'] ?? 'cash') === 'cash' ? 'cod' : $data['method'],
                    'status' => 'success',
                ]
            );
        });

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

        $branch = Branch::query()
            ->when($user->restaurant_id, fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->find($data['branch_id'] ?? $user->branch_id);
        if (!$branch) {
            return $this->fail('Branch not found', 404);
        }

        $branch->forceFill([
            'is_closed' => $data['is_closed'],
            'close_reason' => $data['is_closed'] ? ($data['close_reason'] ?? null) : null,
        ])->save();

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

    private function canTransition(User $user, string $from, string $to): bool
    {
        if ($from === $to) {
            return false;
        }
        if ($user->hasAnyRole(self::MANAGER_ROLES, 'web')) {
            $flow = ['pending', 'accepted', 'preparing', 'ready', 'dispatched', 'delivered'];
            if ($to === 'cancelled') {
                return !in_array($from, ['delivered', 'served', 'cancelled'], true);
            }
            if ($to === 'served') {
                return $from === 'ready';
            }
            $fromIndex = array_search($from, $flow, true);
            $toIndex = array_search($to, $flow, true);
            return $fromIndex !== false && $toIndex !== false && $toIndex > $fromIndex;
        }

        foreach (self::TRANSITIONS as $role => $map) {
            if ($user->hasRole($role, 'web') && in_array($to, $map[$from] ?? [], true)) {
                return true;
            }
        }
        return false;
    }

    private function applyStatus(Order $order, string $status, User $user, ?string $note = null): void
    {
        $from = $order->order_status;

        DB::transaction(function () use ($order, $status, $user, $note, $from) {
            $order->order_status = $status;

            if ($status === 'delivered') {
                $order->order_delivery_time = now();
                $order->payment_status = 'paid';
                Payment::where('order_id', $order->id)->update(['status' => 'success']);
            }
            if ($status === 'cancelled') {
                $order->payment_status = 'unpaid';
                Payment::where('order_id', $order->id)->update(['status' => 'failed']);
            }
            if ($status === 'served' && $order->table_id) {
                Table::whereKey($order->table_id)->update([
                    'status' => 'available',
                    'waiter_id' => null,
                    'customer_name' => null,
                    'customer_phone' => null,
                ]);
            }

            $order->save();
            $this->recordHistory($order, $from, $status, $user, $note);

            if ($status === 'ready') {
                $this->deductRecipesForOrder($order, $user);
            }
        });

        $this->dispatchStatusNotifications($order, $status);
    }

    private function deductRecipesForOrder(Order $order, User $user): void
    {
        if (!Schema::hasTable('product_recipes') || !Schema::hasTable('inventory_items')) {
            return;
        }

        $order->loadMissing('items');
        foreach ($order->items as $orderItem) {
            if (!$orderItem->product_id) {
                continue;
            }
            $recipes = ProductRecipe::where('product_id', $orderItem->product_id)
                ->where(function ($q) use ($orderItem) {
                    $q->whereNull('variant_name');
                    if ($orderItem->variant) {
                        $q->orWhere('variant_name', $orderItem->variant);
                    }
                })
                ->get();

            foreach ($recipes as $recipe) {
                $item = InventoryItem::whereKey($recipe->inventory_item_id)
                    ->when($order->branch_id, fn ($q) => $q->where(fn ($sub) => $sub->where('branch_id', $order->branch_id)->orWhereNull('branch_id')))
                    ->first();
                if (!$item) {
                    continue;
                }

                $deductQty = round((float) $recipe->quantity * (int) $orderItem->quantity, 3);
                if ($deductQty <= 0) {
                    continue;
                }

                $item->current_quantity = max(0, (float) $item->current_quantity - $deductQty);
                $item->save();

                StockMovement::create([
                    'inventory_item_id' => $item->id,
                    'branch_id' => $order->branch_id,
                    'type' => 'order_deduction',
                    'quantity' => -$deductQty,
                    'unit_cost' => $item->average_cost_per_unit,
                    'total_cost' => round($deductQty * (float) $item->average_cost_per_unit, 2),
                    'order_id' => $order->id,
                    'note' => "Order {$order->unique_order_id} ready",
                    'created_by' => $user->id,
                ]);

                if ($item->isLowStock()) {
                    $this->notifyBranchRoles(
                        $item->restaurant_id,
                        $item->branch_id,
                        ['branch', 'Restaurant', 'branch-kitchen'],
                        'low_stock',
                        'Low Stock Alert',
                        "{$item->name} is low ({$item->current_quantity} / {$item->minimum_quantity} {$item->unit}).",
                        ['inventory_item_id' => $item->id]
                    );
                }
            }
        }
    }

    private function dispatchStatusNotifications(Order $order, string $status): void
    {
        $payload = ['order_id' => $order->id, 'unique_order_id' => $order->unique_order_id, 'status' => $status];

        if ($status === 'accepted') {
            $this->notifyBranchRoles(
                $order->restaurant_id,
                $order->branch_id,
                ['branch-kitchen'],
                'new_order',
                'New Kitchen Order',
                "Order {$order->unique_order_id} is ready to prepare.",
                $payload
            );
        } elseif ($status === 'ready') {
            if ($order->order_type === 'dine_in') {
                if ($order->waiter_id) {
                    $this->notifyUser($order->waiter_id, 'order_ready', 'Dine-in Order Ready', "Order {$order->unique_order_id} is ready to serve.", $payload);
                } else {
                    $this->notifyBranchRoles($order->restaurant_id, $order->branch_id, ['waiter'], 'order_ready', 'Dine-in Order Ready', "Order {$order->unique_order_id} is ready to serve.", $payload);
                }
            } else {
                $this->notifyBranchRoles(
                    $order->restaurant_id,
                    $order->branch_id,
                    ['branch', 'branch-cashier'],
                    'order_ready',
                    'Order Ready',
                    "Order {$order->unique_order_id} is ready for dispatch/pickup.",
                    $payload
                );
            }
        } elseif ($status === 'cancelled') {
            $this->notifyBranchRoles(
                $order->restaurant_id,
                $order->branch_id,
                ['branch-kitchen', 'branch-cashier'],
                'order_cancelled',
                'Order Cancelled',
                "Order {$order->unique_order_id} was cancelled.",
                $payload
            );
        }
    }

    private function recordHistory(Order $order, ?string $from, string $to, User $user, ?string $note): void
    {
        if (!Schema::hasTable('order_status_histories')) {
            return;
        }
        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'changed_by' => $user->id,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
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
            $caps = array_merge($caps, ['accept_orders', 'collect_payment', 'create_order', 'view_sales', 'view_present_now']);
        }
        return array_values(array_unique($caps));
    }

    private function formatUser(User $user): array
    {
        $branch = $user->branch_id ? Branch::find($user->branch_id) : null;
        $restaurant = $user->restaurant_id
            ? \App\Models\Restaurant::find($user->restaurant_id)
            : ($branch?->restaurant_id ? \App\Models\Restaurant::find($branch->restaurant_id) : null);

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
            'created_at' => optional($order->created_at)?->timezone('Asia/Karachi')->format('d M Y, h:i A'),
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

        if ($detailed && Schema::hasTable('order_status_histories')) {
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
