<?php

namespace App\Http\Controllers;

use App\Models\AbandonedCart;
use App\Models\Branch;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\RestaurantArea;
use App\Models\User;
use App\Services\OrderPricing;
use App\Services\OrderWorkflow;
use App\Support\StripeGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** Bigger cash orders have to be confirmed by phone. */
    private const CASH_ORDER_LIMIT = 50000;

    public function __construct(private OrderWorkflow $workflow, private OrderPricing $pricing) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $branches = $this->branchChoices();
        $selectedBranch = $branches->isNotEmpty() ? $request->branch_id : null;

        $baseQuery = Order::visibleTo($user)->with(['items', 'restaurant', 'branch', 'table'])->latest()
            ->when($selectedBranch, fn ($q) => $q->where('branch_id', $selectedBranch));

        $deliveryOrders = (clone $baseQuery)->where('order_type', 'delivery')->unfinished()->get();
        $takeawayOrders = (clone $baseQuery)->whereIn('order_type', ['takeaway', 'pickup'])->unfinished()->get();
        // Served tables stay here until the bill is paid.
        $dineInOrders = (clone $baseQuery)->where('order_type', 'dine_in')
            ->where(fn ($q) => $q->unfinished()->orWhere(fn ($unpaid) => $unpaid->awaitingPayment()))->get();

        // shortcut: history tabs show the latest 100; older orders are in the revenue report.
        $completedOrders = (clone $baseQuery)->completed()->limit(100)->get();
        $cancelledOrders = (clone $baseQuery)->where('order_status', 'cancelled')->limit(100)->get();

        $riders = User::withRole('rider')
            ->when($user->restaurant_id, fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->when($user->branch_id, fn ($q) => $q->where('branch_id', $user->branch_id))
            ->where('status', 'active')->orderBy('name')->get(['id', 'name', 'branch_id']);

        return view('restourent.order.index', [
            ...compact('deliveryOrders', 'takeawayOrders', 'dineInOrders', 'completedOrders', 'cancelledOrders', 'riders', 'branches', 'selectedBranch'),
            'nextStatuses' => fn (Order $order) => $this->workflow->nextStatuses($user, $order),
            'canManage' => $user->hasAnyRole(OrderWorkflow::MANAGER_ROLES, 'web'),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,preparing,ready,served,dispatched,delivered,cancelled',
            'note' => 'nullable|string|max:200',
        ]);
        $order = Order::visibleTo($request->user())->findOrFail($id);
        abort_unless(
            $this->workflow->canMove($request->user(), $order->order_status, $request->status),
            422, "This order cannot go from {$order->order_status} to {$request->status}."
        );

        $this->workflow->move($order, $request->status, $request->user(), $request->note);

        return response()->json([
            'success' => 'Order updated to '.ucfirst($request->status),
            'new_status' => ucfirst($request->status),
            'payment_status' => $order->payment_status,
        ]);
    }

    public function refund(Request $request, $id)
    {
        $data = $request->validate(['reason' => 'required|string|max:200']);
        abort_unless($request->user()->hasAnyRole(OrderWorkflow::MANAGER_ROLES, 'web'), 403);

        $this->workflow->refund(Order::visibleTo($request->user())->findOrFail($id), $request->user(), $data['reason']);

        return response()->json(['success' => 'Order refunded.']);
    }

    public function collectPayment(Request $request, $id)
    {
        $data = $request->validate(['method' => 'required|in:cash,card,online']);
        $this->workflow->collectPayment(Order::visibleTo($request->user())->findOrFail($id), $request->user(), $data['method'], null);

        return response()->json(['success' => 'Payment saved.']);
    }

    public function assignRider(Request $request)
    {
        $data = $request->validate(['order_id' => 'required|integer', 'rider_id' => 'required|integer']);
        $this->workflow->assignRider(
            Order::visibleTo($request->user())->findOrFail($data['order_id']), $data['rider_id'], $request->user()
        );

        return response()->json(['success' => true, 'message' => 'Rider assigned successfully']);
    }

    /** Order placed by a customer on the website or in the app. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_type' => 'nullable|in:delivery,pickup,dine_in,takeaway',
            'delivery_name' => 'required|string|max:120',
            'delivery_phone' => 'required|string|max:30',
            'fulladdress' => ['nullable', 'string', 'max:500', Rule::requiredIf(($request->order_type ?? 'delivery') === 'delivery')],
            'area_id' => 'nullable|integer',
            'branch_id' => 'nullable|integer',
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|max:50',
            'items.*.instructions' => 'nullable|string|max:300',
            'payment_method' => 'required|in:cod,stripe',
            'stripe_token' => 'required_if:payment_method,stripe|nullable|string',
        ], [
            'fulladdress.required' => 'Please enter your delivery address.',
        ], ['delivery_name' => 'name', 'delivery_phone' => 'phone number']);

        $phone = $this->mobileNumber($data['delivery_phone']);
        abort_if(! $phone, 422, 'Please enter a valid mobile number, for example 0300 1234567.');

        $restaurant = $request->filled('restaurant_id')
            ? Restaurant::findOrFail($request->restaurant_id)
            : Restaurant::where('status', 'active')->firstOrFail();
        $type = $data['order_type'] ?? 'delivery';
        [$branch, $fee, $time] = $type === 'delivery'
            ? $this->deliveryFor($restaurant, $data)
            : [Branch::where('restaurant_id', $restaurant->id)->find($data['branch_id'] ?? null), 0.0, 'N/A'];
        abort_if(! $branch, 422, 'Please select a branch.');

        $closed = $restaurant->closedMessage() ?? $branch->closedMessage();
        abort_if($closed !== null, 422, (string) $closed);

        [$items, $subtotal] = $this->pricing->price($request->input('items'), $restaurant->id, $branch);
        abort_if(
            $data['payment_method'] === 'cod' && $subtotal > self::CASH_ORDER_LIMIT,
            422, 'For orders above Rs. '.number_format(self::CASH_ORDER_LIMIT)." please call us on {$restaurant->phone}."
        );

        // A double click or a retry must not cook the same food twice.
        $repeatKey = 'order:'.sha1(json_encode([$phone, $type, $branch->id, $items]));
        abort_if(! Cache::add($repeatKey, 1, 60), 422, 'We already received this order. To order the same again, please wait a minute.');

        try {
            $byCard = $data['payment_method'] === 'stripe';
            $gateway = $byCard ? StripeGateway::for($restaurant->id) : null;
            $order = $this->save($restaurant->id, $branch, $items, $subtotal, $fee, [
                'meta_event_id' => (string) Str::uuid(),
                'area_id' => $type === 'delivery' ? $data['area_id'] : null,
                'order_type' => $type,
                'order_source' => in_array($request->order_source, ['website', 'mobile', 'chatbot', 'whatsapp', 'instagram'], true) ? $request->order_source : 'website',
                'user_id' => $request->user('sanctum')?->id ?? $request->user()?->id,
                'note' => $data['note'] ?? null,
                'payment_method' => $byCard ? 'online' : 'cod',
                'delivery_name' => $data['delivery_name'],
                'delivery_phone' => $phone,
                'delivery_address' => $data['fulladdress'] ?? ucfirst(str_replace('_', ' ', $type)),
            ]);
            if ($gateway) {
                $this->takeCardPayment($gateway, $order, $data['stripe_token']);
            }
        } catch (\Throwable $e) {
            Cache::forget($repeatKey);
            throw $e;
        }

        $this->workflow->announceNewOrder($order);
        $this->reportPurchase($request, $order);
        $this->emptyCart($restaurant->id);

        return $this->receipt($order, $restaurant, $branch, $items, $time);
    }

    /** Order taken by staff in the staff app. Hours and online pauses do not apply to them. */
    public function storeForStaff(User $user, Branch $branch, array $data): Order
    {
        [$items, $subtotal] = $this->pricing->price($data['items'], $branch->restaurant_id, $branch);

        return DB::transaction(function () use ($user, $branch, $data, $items, $subtotal) {
            $order = $this->save($branch->restaurant_id, $branch, $items, $subtotal, 0, [
                'order_type' => $data['order_type'],
                'order_source' => 'offline',
                'order_status' => 'accepted',
                'payment_method' => 'cod',
                'note' => $data['note'] ?? null,
                'delivery_name' => $data['delivery_name'] ?? 'Walk-in Customer',
                'delivery_phone' => $data['delivery_phone'] ?? null,
                'delivery_address' => ucfirst(str_replace('_', ' ', $data['order_type'])),
                'table_id' => $data['order_type'] === 'dine_in' ? $data['table_id'] : null,
                'waiter_id' => $user->hasRole('waiter', 'web') ? $user->id : null,
                'cashier_id' => $user->hasRole('branch-cashier', 'web') ? $user->id : null,
            ]);
            $this->workflow->recordHistory($order, null, 'accepted', $user, 'Staff order created');
            $this->workflow->syncTable($order->table_id);

            return $order;
        });
    }

    /** Sale at the web counter: paid on the spot, except deliveries, which go to the kitchen. */
    public function storePOSOrder(Request $request)
    {
        $data = $request->validate([
            'cart' => 'required|array|min:1|max:50',
            'order_type' => 'nullable|in:delivery,takeaway,dine_in,pickup',
            'order_source' => 'nullable|in:offline,website,whatsapp,instagram',
            'payment_method' => 'nullable|in:Cash,cod,online,card',
            'customer_name' => 'required_if:order_type,delivery|nullable|string|max:120',
            'customer_phone' => 'required_if:order_type,delivery|nullable|string|max:30',
            'customer_address' => 'required_if:order_type,delivery|nullable|string|max:500',
            'area_id' => 'required_if:order_type,delivery|nullable|integer',
        ], ['required_if' => 'Delivery needs the customer\'s :attribute.'], [
            'customer_name' => 'name', 'customer_phone' => 'phone', 'customer_address' => 'address', 'area_id' => 'area',
        ]);

        $branch = $this->workingBranch($request);
        $delivery = ($data['order_type'] ?? null) === 'delivery';
        $fee = $delivery ? $this->deliveryFee($branch, (int) $data['area_id'], $data['customer_address'])[0] : 0.0;
        $method = $data['payment_method'] ?? 'Cash';
        $paid = ! $delivery || $method !== 'cod';
        [$items, $subtotal] = $this->pricing->price($request->input('cart'), $branch->restaurant_id, $branch);

        $order = DB::transaction(function () use ($request, $data, $branch, $delivery, $fee, $method, $paid, $items, $subtotal) {
            $order = $this->save($branch->restaurant_id, $branch, $items, $subtotal, $fee, [
                'order_type' => $data['order_type'] ?? 'takeaway',
                'order_source' => $data['order_source'] ?? 'offline',
                'order_status' => $delivery ? 'accepted' : 'delivered',
                'payment_method' => $method,
                'payment_status' => $paid ? 'paid' : 'unpaid',
                'cashier_id' => $request->user()->id,
                'area_id' => $delivery ? $data['area_id'] : null,
                'delivery_name' => $data['customer_name'] ?? null,
                'delivery_phone' => $data['customer_phone'] ?? null,
                'delivery_address' => $data['customer_address'] ?? null,
            ]);
            $this->workflow->recordHistory($order, null, $order->order_status, $request->user(), 'Counter sale');
            $this->workflow->syncStock($order, $request->user());

            return $order;
        });

        return response()->json(['success' => true, 'order_data' => $this->printable($order)]);
    }

    public function getPrintData(Request $request, $id)
    {
        $order = Order::visibleTo($request->user())->findOrFail($id);

        return response()->json(['success' => true, 'order_data' => $this->printable($order)]);
    }

    /** @return array{0: Branch, 1: float, 2: string} branch, fee and delivery time */
    private function deliveryFor(Restaurant $restaurant, array $data): array
    {
        abort_if(empty($data['area_id']), 422, 'Please select your delivery area before placing the order.');
        $areaId = (int) $data['area_id'];
        $branches = Branch::where('restaurant_id', $restaurant->id)->get();
        $branch = $branches->firstWhere('id', $data['branch_id'] ?? null)
            ?? $branches->first(fn (Branch $b) => $b->servesAreaNormally($areaId));
        abort_if(! $branch, 422, 'Sorry, no branch delivers to your selected area. Please select a branch or area again.');

        return [$branch, ...$this->deliveryFee($branch, $areaId, $data['fulladdress'])];
    }

    /** @return array{0: float, 1: string} fee and delivery time */
    private function deliveryFee(Branch $branch, int $areaId, ?string $address): array
    {
        $area = RestaurantArea::where('restaurant_id', $branch->restaurant_id)->where('area_id', $areaId)->first();
        abort_if(! $area, 422, 'We do not deliver to this area yet. Please choose another area or pickup.');
        $extra = $branch->isAddressOrAreaFar($areaId, $address)
            ? ((int) $area->extra_delivery_fee ?: (int) $branch->extra_delivery_fee)
            : 0;

        return [(float) $area->delivery_fee + $extra, $area->duration ?: '30-45 Mins'];
    }

    private function save(string $restaurantId, Branch $branch, array $items, float $subtotal, float $fee, array $details): Order
    {
        return DB::transaction(function () use ($restaurantId, $branch, $items, $subtotal, $fee, $details) {
            $order = Order::create([
                'unique_order_id' => 'ORD-'.strtoupper(bin2hex(random_bytes(6))),
                'restaurant_id' => $restaurantId,
                'branch_id' => $branch->id,
                'order_status' => 'pending',
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'delivery_charges' => $fee,
                'total_amount' => $subtotal + $fee,
                'full_address' => $details['delivery_address'] ?? null,
                ...$details,
            ]);
            $order->items()->createMany(array_map(fn ($item) => [
                'product_id' => $item['product_id'],
                'item_name_snapshot' => $item['name'],
                'price_snapshot' => $item['price'],
                'quantity' => $item['qty'],
                'variant' => $item['variant'],
                'option' => $item['option'],
                'addons' => $item['addons'],
                'instructions' => $item['instructions'],
                'total_price' => $item['qty'] * $item['price'],
            ], $items));
            Payment::create([
                'order_id' => $order->id,
                'restaurant_id' => $restaurantId,
                'branch_id' => $branch->id,
                'amount' => $order->total_amount,
                'method' => strtolower($order->payment_method),
                'status' => $order->payment_status === 'paid' ? 'success' : 'pending',
            ]);

            return $order;
        });
    }

    /** The order is saved first, so a charged customer always has an order. */
    private function takeCardPayment(StripeGateway $gateway, Order $order, string $token): void
    {
        $payment = Payment::where('order_id', $order->id)->firstOrFail();
        try {
            $transactionId = $gateway->charge((float) $order->total_amount, $token, $order->unique_order_id);
        } catch (\Throwable $e) {
            $order->update(['order_status' => 'cancelled']);
            $payment->update(['status' => 'failed']);
            throw $e;
        }

        try {
            DB::transaction(function () use ($order, $payment, $transactionId) {
                $payment->update(['status' => 'success', 'transaction_id' => $transactionId]);
                $order->update(['payment_status' => 'paid']);
            });
        } catch (\Throwable $e) {
            $gateway->refund($transactionId);
            throw $e;
        }
    }

    /** 03XXXXXXXXX for any way of writing a Pakistani mobile number, or null. */
    private function mobileNumber(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        return preg_match('/^(?:0092|92|0)?(3\d{9})$/', $digits, $match) ? '0'.$match[1] : null;
    }

    private function emptyCart(string $restaurantId): void
    {
        AbandonedCart::where('restaurant_id', $restaurantId)
            ->where(fn ($q) => $q->where('session_id', session()->getId())
                ->when(auth()->id(), fn ($q, $id) => $q->orWhere('user_id', $id)))
            ->delete();
        session()->forget('cart_'.$restaurantId);
    }

    private function receipt(Order $order, Restaurant $restaurant, Branch $branch, array $items, string $time): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'order_id' => $order->unique_order_id,
            'event_id' => $order->meta_event_id,
            'restaurant' => $restaurant->name,
            'branch' => $branch->name,
            'eta' => $time,
            'fee' => number_format((float) $order->delivery_charges, 2),
            'subtotal' => number_format((float) $order->subtotal, 2),
            'total' => number_format((float) $order->total_amount, 2),
            'items' => $items,
            'customer' => $order->delivery_name,
            'customerphone' => $order->delivery_phone,
            'customeraddress' => $order->delivery_address,
            'order_type' => $order->order_type,
            'order_date' => $order->formattedOrderDate(),
            'redirect' => url()->previous(),
        ]);
    }

    private function printable(Order $order): array
    {
        $order->loadMissing(['items', 'branch.restaurant', 'area.city', 'table']);

        return [
            'id' => $order->id,
            'restaurant_name' => $order->branch?->restaurant?->name ?? 'The Stove Club',
            'branch_name' => $order->branch?->name ?? 'Main Branch',
            'address' => $order->branch?->location ?? '',
            'phone' => $order->branch?->phone ?? '',
            'order_id' => $order->unique_order_id ?? $order->id,
            'subtotal' => number_format((float) $order->subtotal, 2, '.', ''),
            'delivery_fee' => number_format((float) $order->delivery_charges, 2, '.', ''),
            'total_amount' => number_format((float) $order->total_amount, 2, '.', ''),
            'area_name' => $order->area?->name ?? 'N/A',
            'city_name' => $order->area?->city?->name ?? '',
            'table_name' => $order->table?->table_name,
            'delivery_name' => $order->delivery_name,
            'delivery_phone' => $order->delivery_phone,
            'delivery_address' => $order->full_address ?? $order->delivery_address,
            'order_note' => $order->note,
            'payment_method' => strtoupper($order->payment_method),
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
            'items' => $order->items,
            'order_type' => $order->order_type,
            'order_date' => $order->formattedOrderDate(),
        ];
    }

    private function reportPurchase(Request $request, Order $order): void
    {
        $accessToken = config('services.facebook.access_token');
        if (! $accessToken) {
            return;
        }

        try {
            $pixelId = config('services.facebook.pixel_id', '962600659598773');
            Http::timeout(5)->post("https://graph.facebook.com/v19.0/{$pixelId}/events", [
                'data' => [[
                    'event_name' => 'Purchase',
                    'event_time' => time(),
                    'event_id' => 'purchase_'.$order->id,
                    'action_source' => 'website',
                    'user_data' => [
                        'client_ip_address' => $request->ip(),
                        'client_user_agent' => $request->header('User-Agent'),
                        'ph' => hash('sha256', trim($order->delivery_phone)),
                        'fn' => hash('sha256', strtolower(trim($order->delivery_name))),
                    ],
                    'custom_data' => ['currency' => 'PKR', 'value' => (float) $order->total_amount],
                ]],
                'access_token' => $accessToken,
            ]);
        } catch (\Exception $e) {
            Log::error('CAPI Error: '.$e->getMessage());
        }
    }
}
