<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use \App\Models\OrderItem;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Payment;
use App\Models\Restaurant;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Staff;

use App\Services\MetaConversionsApi;
use Illuminate\Support\Str;
class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $user = auth()->user();
    $selectedBranch = $request->branch_id;

    // Base Query with Eager Loading
    $baseQuery = Order::with(['items', 'restaurant', 'branch', 'table'])->latest();

    // 1. Role Check: Restaurant Owner
    if ($user->hasRole('Restaurant')) {
        // Owner ko uske restaurant ke tamam orders dikhao
        $baseQuery->where('restaurant_id', $user->restaurant_id);
        
        // Agar dropdown se branch filter select kiya gaya ho
        if ($selectedBranch) {
            $baseQuery->where('branch_id', $selectedBranch);
        }
        
        // Dropdown ke liye saari branches fetch karein
        $branches = \App\Models\Branch::where('restaurant_id', $user->restaurant_id)->get();
    } 
    // 2. Role Check: Branch Staff (Cashier/Kitchen)
    else {
        $baseQuery->where('branch_id', $user->branch_id);
        $branches = collect(); // Staff ke liye dropdown khali rakhein
    }

    // --- Tab Filtering Logic ---
    $deliveryOrders = (clone $baseQuery)->where('order_type', 'delivery')
                        ->whereNotIn('order_status', ['delivered', 'cancelled'])->get();

    $takeawayOrders = (clone $baseQuery)->whereIn('order_type', ['takeaway', 'pickup'])
                        ->whereNotIn('order_status', ['delivered', 'cancelled'])->get();

    $dineInOrders   = (clone $baseQuery)->where('order_type', 'dine_in')
                        ->whereNotIn('order_status', ['served', 'delivered', 'cancelled'])->get();

    $completedOrders = (clone $baseQuery)->whereIn('order_status', ['delivered', 'served'])->get();
    
    $cancelledOrders = (clone $baseQuery)->where('order_status', 'cancelled')->get();

    // Riders list (Current context ki branch ke mutabiq)
    $riders = Staff::where('branch_id', $selectedBranch ?? $user->branch_id)->get();

    return view('restourent.order.index', compact(
        'deliveryOrders', 'takeawayOrders', 'dineInOrders', 
        'completedOrders', 'cancelledOrders', 'riders', 'branches', 'selectedBranch'
    ));
}
// Status change karne ke liye professional method
public function updateStatus(Request $request, $id)
{
    \DB::beginTransaction();
    try {
        $order = Order::findOrFail($id);
        $order->order_status = $request->status;

        // Delivered Logic
        if ($request->status === 'delivered') {
             $order->order_delivery_time = now(); 
            $order->payment_status = 'paid'; 
            $payment = \App\Models\Payment::where('order_id', $order->id)->first();
            if ($payment) {
                $payment->status = 'success'; 
                $payment->save();
            }
        }

        // Cancelled Logic
        if ($request->status === 'cancelled') {
            $order->payment_status = 'unpaid'; 
            $payment = \App\Models\Payment::where('order_id', $order->id)->first();
            if ($payment) {
                $payment->update(['status' => 'failed']); 
            }
        }

        $order->save();
        \DB::commit();

        $statusClasses = [
            'pending' => 'badge-light', 'accepted' => 'badge-primary', 'preparing' => 'badge-info',
            'ready' => 'badge-secondary', 'dispatched' => 'badge-warning', 'delivered' => 'badge-success', 'cancelled' => 'badge-danger'
        ];

        return response()->json([
            'success' => "Order updated to " . ucfirst($request->status),
            'new_status' => ucfirst($request->status),
            'new_class' => $statusClasses[$request->status] ?? 'badge-dark',
            'payment_status' => $order->payment_status,
            'html' => view('restourent.order.partials.actions', compact('order'))->render()
        ]);
    } catch (\Exception $e) {
        \DB::rollback();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function bulkUpdateStatus(Request $request)
{
    $request->validate([
        'order_ids' => 'required|array|min:1',
        'order_ids.*' => 'integer|exists:orders,id',
        'status' => 'required|string|in:accepted,preparing,ready,dispatched,delivered,cancelled',
    ]);

    $user = auth()->user();
    $query = Order::whereIn('id', $request->order_ids);

    if ($user->restaurant_id) {
        $branchIds = \App\Models\Branch::where('restaurant_id', $user->restaurant_id)->pluck('id');
        $query->where(function ($q) use ($user, $branchIds) {
            $q->where('restaurant_id', $user->restaurant_id)
              ->orWhereIn('branch_id', $branchIds);
        });
    } elseif ($user->branch_id) {
        $query->where('branch_id', $user->branch_id);
    }

    $orders = $query->get();
    $updated = 0;

    foreach ($orders as $order) {
        $order->order_status = $request->status;

        if ($request->status === 'delivered') {
            $order->order_delivery_time = now();
            $order->payment_status = 'paid';
            $payment = \App\Models\Payment::where('order_id', $order->id)->first();
            if ($payment) {
                $payment->status = 'success';
                $payment->save();
            }
        }

        if ($request->status === 'cancelled') {
            $order->payment_status = 'unpaid';
            $payment = \App\Models\Payment::where('order_id', $order->id)->first();
            if ($payment) {
                $payment->update(['status' => 'failed']);
            }
        }

        $order->save();
        $updated++;
    }

    return response()->json([
        'success' => true,
        'message' => $updated . ' order(s) updated to ' . ucfirst($request->status),
        'updated' => $updated,
    ]);
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

     return view('restourent.order.create');

    }


public function assignRider(Request $request)
{
    $request->validate([
        'order_id' => 'required',
        'rider_name' => 'required'
    ]);

    $order = Order::findOrFail($request->order_id);

    $order->update([
        'rider_name' => $request->rider_name,
        'order_status' => 'dispatched'
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Rider assigned successfully'
    ]);
}
public function store(Request $request)
{
    $metaEventId = (string) Str::uuid();
    // dd($request->all());
    // 1. Validation
    $request->validate([
        'delivery_name'    => 'required',
        'delivery_phone'   => 'required',
 
        'fulladdress' => 'required',
        'items'            => 'required|array',
        'payment_method'   => 'required|in:cod,stripe',
        'stripe_token'     => 'required_if:payment_method,stripe',
        'grand_total'      => 'required|numeric'
        
    ]);

    // --- BRANCH LOGIC (Pickup vs Delivery) ---
    $branch_id = null;
$delivery_fee = 0;
$delivery_time = "";
$restaurant_id = null;
    $branch = null;
    if ($request->order_type === 'pickup' || $request->order_type === 'dine_in') {
        $branch_id = $request->branch_id;
        if (!$branch_id) {
            return response()->json(['status' => 'error', 'message' => 'Please select a branch'], 422);
        }
        $branch = \App\Models\Branch::find($branch_id);
        $delivery_fee = 0;
        $delivery_time = "N/A";
    } else {
        if (!$request->filled('area_id')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please select your delivery area before placing the order.'
            ], 422);
        }

        $branch = $request->filled('branch_id')
            ? \App\Models\Branch::find($request->branch_id)
            : null;

        if (!$branch) {
            $areaId = (string) $request->area_id;
            $branch = \App\Models\Branch::whereJsonContains('area_id', $areaId)->first();
            if (!$branch) {
                $branch = \App\Models\Branch::whereJsonContains('area_id', (int) $request->area_id)->first();
            }
        }

        if (!$branch) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sorry, no branch delivers to your selected area. Please select a branch or area again.'
            ], 422);
        }
       $branch_id = $branch->id;

    // Delivery Fee aur Time nikalna
    $areaDetails = \App\Models\RestaurantArea::where('area_id', $request->area_id)->first();
    if ($areaDetails) {
        $baseFee = (int) ($areaDetails->delivery_fee ?? 0);
        $isFar = $branch && $branch->isAddressOrAreaFar($request->area_id, $request->fulladdress);
        $extraFee = 0;
        if ($isFar) {
            $areaExtra = (int) ($areaDetails->extra_delivery_fee ?? 0);
            $branchExtra = (int) ($branch->extra_delivery_fee ?? 0);
            $extraFee = $areaExtra > 0 ? $areaExtra : $branchExtra;
        }
        $delivery_fee = $baseFee + $extraFee;
        $delivery_time = $areaDetails->duration ?? '30-45 Mins';
    }
    }

    if ($branch) {
        if ($branch->is_closed) {
            return response()->json([
                'status' => 'error',
                'message' => $branch->close_reason ?: "{$branch->name} is temporarily closed."
            ], 422);
        }
        if (!$branch->isWithinOperatingHours()) {
            return response()->json([
                'status' => 'error',
                'message' => "{$branch->name} is currently closed. Ordering hours: {$branch->formattedHours()}."
            ], 422);
        }
    }

    $all_items = $request->items;
    $firstItem = reset($all_items);
    $restaurant_id = $request->restaurant_id ?? $firstItem['restaurant_id'];
$restaurant = \App\Models\Restaurant::find($restaurant_id);
$branch = \App\Models\Branch::find($branch_id);

if (!$restaurant) {
    return response()->json(['error' => 'Restaurant record missing'], 404);
}

    // Never trust client-sent prices/totals: recompute from the database.
    $pricingError = $this->recalculateOrderTotals($request, $restaurant, (float) $delivery_fee);
    if ($pricingError !== null) {
        return response()->json(['status' => 'error', 'message' => $pricingError], 422);
    }
    $all_items = $request->items;
    // --- STRIPE PAYMENT ---
    $transactionId = null;
    $paymentStatus = 'pending';

    if ($request->payment_method === 'stripe') {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
        try {
            $intent = \Stripe\PaymentIntent::create([
                'amount' => $request->grand_total * 100, // Amount in cents
                'currency' => 'pkr',
                'automatic_payment_methods' => ['enabled' => true, 'allow_redirects' => 'never'],
                'payment_method' => $request->stripe_token,
                'confirm' => true,
            ]);

            $transactionId = $intent->id;
            $paymentStatus = 'success';
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment failed', 'message' => $e->getMessage()], 422);
        }
    }

    $methodForDb = ($request->payment_method === 'stripe') ? 'online' : 'cod';
    $statusForDb = ($request->payment_method === 'stripe') ? 'paid' : 'unpaid';

    // --- DATABASE TRANSACTION ---
    \DB::beginTransaction();
    try {
        $uniqueOrderId = 'ORD-' . strtoupper(bin2hex(random_bytes(6)));
        // Order Create
        $order = \App\Models\Order::create([
        
'meta_event_id' => $metaEventId,
            'unique_order_id'  => $uniqueOrderId,
            'restaurant_id'    => $restaurant_id,
            'area_id'          => $request->order_type === 'pickup' ? null : $request->area_id, // <--- YE ADD KAREIN
            'branch_id'        => $branch_id,
            'order_type'       => $request->order_type ?? 'delivery',
            'order_source'     => in_array($request->order_source, ['website','mobile','chatbot','whatsapp','instagram'], true) ? $request->order_source : 'website',
            'user_id'          => optional($request->user('sanctum'))->id ?? optional(auth()->user())->id,
            'note'             => $request->note,
            'payment_method'   => $methodForDb,
            'payment_status'   => $statusForDb,
            'subtotal'         => $request->subtotal,
            'delivery_charges' => ($request->order_type === 'pickup') ? 0 : (float) $request->delivery_fee,
            'total_amount'     => $request->grand_total,
            'delivery_name'    => $request->delivery_name,
            'delivery_phone'   => $request->delivery_phone,
            'rider_name'   => '',
            'delivery_address'             => $request->fulladdress ?? $request->delivery_address ?? '',
            'full_address' => $request->fulladdress,
        ]);

        // Order Items Save
     $orderItemsData = [];

foreach ($all_items as $item) {
    $orderItemsData[] = [
        'order_id' => $order->id,
        'product_id' => $item['product_id'],
        'item_name_snapshot' => $item['name'],
        'price_snapshot' => $item['price'],
        'quantity' => $item['qty'],
        'variant' => $item['variant'],
        'option' => $item['option'],
        'addons' => $item['addons'],
        'instructions' => $item['instructions'] ?? null,
        'total_price' => $item['qty'] * $item['price'],
        'created_at' => now(),
        'updated_at' => now(),
    ];
}

DB::table('order_items')->insert($orderItemsData);

        // Payment Record Save
        \App\Models\Payment::create([
            'order_id'      => $order->id,
            'restaurant_id' => $restaurant_id,
            'branch_id'     => $order->branch_id,
            'amount'        => $order->total_amount,
            'method'        => $methodForDb,
            'transaction_id'=> $transactionId,
            'status'        => ($statusForDb === 'paid') ? 'paid' : 'pending',
        ]);
if ($request->filled('rating') || $request->filled('review_comment')) {
            \App\Models\Review::create([
                'order_id'       => $order->id,
                'customer_name'  => $request->delivery_name,
                'customer_phone' => $request->delivery_phone,
                'rating'         => $request->rating ?? 5, // Default 5 agar sirf comment ho
                'comment'        => $request->review_comment,
            ]);
        }
        \DB::commit();
try {
        $pixelId = config('services.facebook.pixel_id', '962600659598773');
        $accessToken = config('services.facebook.access_token');

        if ($accessToken) {
            \Illuminate\Support\Facades\Http::post("https://graph.facebook.com/v19.0/{$pixelId}/events", [
                'data' => [
                    [
                        'event_name' => 'Purchase',
                        'event_time' => time(),
                        'event_id' => 'purchase_' . $order->id,
                        'action_source' => 'website',
                        'user_data' => [
                            'client_ip_address' => $request->ip(),
                            'client_user_agent' => $request->header('User-Agent'),
                            'ph' => !empty($request->delivery_phone) ? hash('sha256', trim($request->delivery_phone)) : null,
                            'fn' => !empty($request->delivery_name) ? hash('sha256', strtolower(trim($request->delivery_name))) : null,
                        ],
                        'custom_data' => [
                            'currency' => 'PKR',
                            'value' => (float) $request->grand_total,
                        ],
                    ],
                ],
                'access_token' => $accessToken,
            ]);
        }
    } catch (\Exception $capiException) {
        \Log::error('CAPI Error: ' . $capiException->getMessage());
    }
        \App\Models\AbandonedCart::where('restaurant_id', $restaurant_id)
    ->where(function($q) {
        $q->where('user_id', auth()->id())
          ->orWhere('session_id', session()->getId());
    })->delete();

session()->forget('cart_' . $restaurant_id);

        return response()->json([
    'status'      => 'success',
    'order_id'    => $uniqueOrderId,
    'event_id' => $metaEventId,
    // Agar restaurant delete ho gaya ho ya na mile, to default text dikhayega
    'restaurant'  => $restaurant->name ?? 'Our Restaurant', 
    
    // Agar branch_id galat ho ya na mile, to Branch Name "Main Branch" dikhayega
    'branch'      => $branch->name ?? 'Main Branch', 
    
    // ETA empty string na jaye, hamesha koi default value ho
    'eta'         => $delivery_time ?: 'N/A', 
    
    // Fee calculation mein agar $delivery_fee zero ho to bhi formatted 0.00 jaye
    'fee'         => number_format((float)($delivery_fee ?? 0), 2),
    
    'subtotal'    => number_format((float)$request->subtotal, 2),
    'total'       => number_format((float)$request->grand_total, 2),
    
    'items'       => $all_items, 
      'customer'    => $request->delivery_name,
    'customerphone'    => $request->delivery_phone,
    'customeraddress'    => $request->fulladdress ?? $request->delivery_address ?? 'N/A',
    'order_type'  => $request->order_type, // AJAX receipt ke logic ke liye ye zaroori hai
    'order_date'  => $order->formattedOrderDate(),
    'redirect'    => url()->previous()
]);
    } catch (\Exception $e) {
        \DB::rollback();
        return response()->json(['error' => 'Order failed', 'message' => $e->getMessage()], 500);
    }
}

    /**
     * Recompute item prices, subtotal, delivery fee and grand total from
     * database values, overwriting whatever the client sent.
     * Returns an error message, or null on success.
     */
    private function recalculateOrderTotals(Request $request, Restaurant $restaurant, float $deliveryFee): ?string
    {
        $items = $request->input('items', []);
        if (!is_array($items) || $items === []) {
            return 'Your cart is empty.';
        }

        $subtotal = 0.0;
        $normalized = [];

        foreach ($items as $item) {
            if (!is_array($item) || empty($item['product_id'])) {
                return 'Invalid item in cart.';
            }

            $qty = (int) ($item['qty'] ?? $item['quantity'] ?? 0);
            if ($qty < 1 || $qty > 50) {
                return 'Invalid quantity in cart.';
            }

            $product = Product::with('addons')
                ->where('id', $item['product_id'])
                ->where('restaurant_id', $restaurant->id)
                ->first();

            if (!$product || !(int) $product->is_available) {
                return 'One of the items is no longer available.';
            }

            $unitPrice = (float) $product->price;

            $variant = $item['variant'] ?? null;
            if (is_string($variant) && $variant !== '' && $variant !== '[]' && $variant !== 'null') {
                $decoded = json_decode($variant, true);
                $variant = is_array($decoded) ? $decoded : ['name' => $variant];
            }
            if (is_array($variant) && !empty($variant['name'])) {
                $match = collect(is_array($product->variants) ? $product->variants : [])
                    ->first(fn ($v) => is_array($v) && ($v['name'] ?? null) === $variant['name']);
                if (!$match) {
                    return "Selected variant is not available for {$product->name}.";
                }
                $unitPrice = (float) ($match['price'] ?? $product->price);
                $item['variant'] = json_encode(['name' => $match['name'], 'price' => $unitPrice]);
            }

            $addons = $item['addons'] ?? [];
            if (is_string($addons) && $addons !== '' && $addons !== '[]' && $addons !== 'null') {
                $decoded = json_decode($addons, true);
                $addons = is_array($decoded) ? $decoded : [];
            }
            $normalizedAddons = [];
            if (is_array($addons)) {
                foreach ($addons as $addon) {
                    $addonId = is_array($addon) ? ($addon['id'] ?? null) : $addon;
                    $dbAddon = $product->addons->firstWhere('id', (int) $addonId);
                    if (!$dbAddon) {
                        return "Selected addon is not available for {$product->name}.";
                    }
                    $unitPrice += (float) $dbAddon->price;
                    $normalizedAddons[] = [
                        'id' => (int) $dbAddon->id,
                        'name' => $dbAddon->name,
                        'price' => (float) $dbAddon->price,
                    ];
                }
            }
            $item['addons'] = json_encode($normalizedAddons);

            $item['product_id'] = (int) $product->id;
            $item['name'] = $product->name;
            $item['price'] = round($unitPrice, 2);
            $item['qty'] = $qty;
            $item['option'] = $item['option'] ?? null;
            if (is_array($item['option'])) {
                $item['option'] = json_encode($item['option']);
            }
            $item['instructions'] = $item['instructions'] ?? null;

            $subtotal += $unitPrice * $qty;
            $normalized[] = $item;
        }

        $fee = $request->order_type === 'pickup' ? 0.0 : $deliveryFee;

        $request->merge([
            'items' => $normalized,
            'subtotal' => round($subtotal, 2),
            'delivery_fee' => round($fee, 2),
            'grand_total' => round($subtotal + $fee, 2),
        ]);

        return null;
    }

public function storePOSOrder(Request $request) {
    $user = Auth::user();

    $validator = Validator::make($request->all(), [
        'total_amount' => 'required',
        'cart'         => 'required|array|min:1',
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'error' => 'Cart is empty or invalid data.']);
    }

    // --- PEHLE DATA CHECK KAREIN (Transaction se pehle) ---
    $branch = \App\Models\Branch::find($user->branch_id);
    $restaurant = \App\Models\Restaurant::find($user->restaurant_id);

    if (!$branch) {
        return response()->json([
            'success' => false, 
            'error' => "Branch ID ({$user->branch_id}) system mein nahi mili. Database mein user ki branch sahi karein."
        ], 404);
    }

    DB::beginTransaction();

    try {
        // Order Create/Update Logic
        if($request->has('edit_id') && !empty($request->edit_id)){
            $order = \App\Models\Order::find($request->edit_id);
            if (!$order) {
                DB::rollBack();
                return response()->json(['success' => false, 'error' => 'Order not found.'], 404);
            }
            $order->items()->delete();
        } else {
            $order = new \App\Models\Order();
        }

        $order->restaurant_id  = $user->restaurant_id;
        $order->branch_id      = $user->branch_id;
        // Front-end se dynamic values uthayein (as discussed earlier)
        $order->order_type     = $request->order_type ?? 'Takeaway'; 
        $order->order_source   = $request->order_source ?? 'Offline';
        $order->payment_method = $request->payment_method ?? 'Cash';
            $order->delivery_name    = $request->customer_name;
        $order->delivery_phone   = $request->customer_phone;
        $order->delivery_address = $request->customer_address;
        $order->payment_status = 'Paid';
        $order->order_status   = 'delivered';
        $order->subtotal       = $request->total_amount;
        $order->total_amount   = $request->total_amount;
        $order->save();

        // Items Loop
        foreach ($request->cart as $item) {
            $orderItem = new \App\Models\OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item['product_id']; 
            $orderItem->item_name_snapshot = $item['name'] ?? 'Item';
            $orderItem->price_snapshot = $item['price'];
            $orderItem->quantity = $item['qty'];
            $orderItem->total_price = $item['price'] * $item['qty'];
            $orderItem->save();
        }

        // Payment entry
        $payment = new \App\Models\Payment();
        $payment->order_id      = $order->id;
        $payment->restaurant_id = $user->restaurant_id;
        $payment->branch_id     = $user->branch_id;
        $payment->amount        = $order->total_amount;
        $payment->method        = strtolower($order->payment_method);
        $payment->status        = 'success';
        $payment->save();

        DB::commit();
          
        return response()->json([
            'success' => true,
            'order_data' => [
                'restaurant_name' => $restaurant->name ?? 'Restaurant',
                'branch_name'     => $branch->name,
                'delivery_name'     => $order->delivery_name,
                'delivery_phone'     => $order->delivery_phone,
                'delivery_address'     => $order->delivery_address,
                'order_type'     => $order->order_type,
                'address'         => $branch->address,
                'phone'           => $branch->phone,
                'order_id'        => $order->id,
                'order_date'      => $order->formattedOrderDate(),
                'total_amount'    => $order->total_amount,
                'items'           => $request->cart
            ]
        ]);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['success' => false, 'error' => "Database Error: " . $e->getMessage()], 500);
    }
    
    
    if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}

// 👇 AB EMAIL YAHAN JAYEGI
try {
    if ($restaurant && $restaurant->email) {
        Mail::to($restaurant->email)
            ->send(new \App\Mail\OrderMail($order, $restaurant));
    }
} catch (\Exception $e) {
    \Log::error("Email failed: " . $e->getMessage());
}
    
    
    
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }


public function getPrintData($id) {
    try {
        $order = \App\Models\Order::with(['items', 'branch.restaurant', 'area.city'])->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'error' => 'Order not found'], 404);
        }

        $branch = $order->branch;
        $restaurant = $branch ? $branch->restaurant : null;
            // dd($order->area_id);

        // --- DYNAMIC DELIVERY FEE LOGIC ---
        $deliveryFee = 0;
        if ($order->order_type == 'delivery') {
            $areaSetting = \App\Models\RestaurantArea::where('area_id', $order->area_id)->first();
            $deliveryFee = ($order->delivery_charges !== null && (float)$order->delivery_charges > 0)
                ? (float) $order->delivery_charges
                : (float) ($areaSetting?->delivery_fee ?? 0);
        }

        return response()->json([
            'success' => true,
            'order_data' => [
                'restaurant_name' => $restaurant->name ?? 'The Stove Club',
                'branch_name'     => $branch?->name ?? 'Main Branch',
                'address'         => $branch?->location ?? '',
                'phone'           => $branch?->phone ?? '',
                'order_id'        => $order->unique_order_id ?? $order->id,
                'subtotal'        => number_format((float) ($order->subtotal ?? 0), 2, '.', ''),
                'delivery_fee'    => number_format($deliveryFee, 2, '.', ''),
                'total_amount'    => number_format((float) ($order->total_amount ?? 0), 2, '.', ''),
                'area_name'       => $order->area?->name ?? 'N/A',
                'city_name'       => $order->area?->city?->name ?? '',
                'delivery_name'   => $order->delivery_name,
                'delivery_phone'  => $order->delivery_phone,
                'delivery_address'=> $order->full_address ?? $order->delivery_address,
                'order_note'      => $order->note,
                'payment_method'  => strtoupper($order->payment_method ?? 'COD'),
                'items'           => $order->items,
                'order_type'      => $order->order_type ?? 'delivery',
                'order_date'      => $order->formattedOrderDate(),
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
public function getOrderDetails($id) {
    try {
        $order = \App\Models\Order::with(['items', 'branch.restaurant', 'area.city'])->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'error' => 'Order not found'], 404);
        }

        $branch = $order->branch;
        $restaurant = $branch ? $branch->restaurant : null;
            // dd($order->area_id);

        // --- DYNAMIC DELIVERY FEE LOGIC ---
        $deliveryFee = 0;
        if ($order->order_type == 'delivery') {
            $areaSetting = \App\Models\RestaurantArea::where('area_id', $order->area_id)->first();
            $deliveryFee = ($order->delivery_charges !== null && (float)$order->delivery_charges > 0)
                ? (float) $order->delivery_charges
                : (float) ($areaSetting?->delivery_fee ?? 0);
        }

        return response()->json([
            'success' => true,
            'order_data' => [
                'restaurant_name' => $restaurant->name ?? 'The Stove Club',
                'branch_name'     => $branch?->name ?? 'Main Branch',
                'address'         => $branch?->location ?? '',
                'phone'           => $branch?->phone ?? '',
                'order_id'        => $order->unique_order_id ?? $order->id,
                'subtotal'        => number_format((float) ($order->subtotal ?? 0), 2, '.', ''),
                'delivery_fee'    => number_format($deliveryFee, 2, '.', ''),
                'total_amount'    => number_format((float) ($order->total_amount ?? 0), 2, '.', ''),
                'area_name'       => $order->area?->name ?? 'N/A',
                'city_name'       => $order->area?->city?->name ?? '',
                'delivery_name'   => $order->delivery_name,
                'delivery_phone'  => $order->delivery_phone,
                'delivery_address'=> $order->full_address ?? $order->delivery_address,
                'order_note'      => $order->note,
                'payment_method'  => strtoupper($order->payment_method ?? 'COD'),
                'items'           => $order->items,
                'order_type'      => $order->order_type ?? 'delivery',
                'order_date'      => $order->formattedOrderDate(),
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}
}
