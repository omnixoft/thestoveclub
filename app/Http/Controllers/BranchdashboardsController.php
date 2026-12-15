<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
  use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BranchdashboardsController extends Controller
{
    
    public function getOrderCount()
{
    if (!auth()->check()) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }
    
    $branch_id = auth()->user()->branch_id;
    $pendingCount = \App\Models\Order::where('branch_id', $branch_id)
        ->where('order_status', 'pending')
        ->count();

    return response()->json(['pending_count' => $pendingCount]);
}
public function dashboard() {


  $user = auth()->user();

    if ($user->hasRole('super-admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('Restaurant')) {
        return redirect()->route('restaurant.dashboard');
    }

    
    
    $restaurant_id = $user->restaurant_id;
    $branch_id     = $user->branch_id;

    // 1. Basic Stats
    $total_categories = \App\Models\Category::where('restaurant_id', $restaurant_id)->count();
    $total_products   = \App\Models\Product::where('restaurant_id', $restaurant_id)->count();
    $total_staff      = \App\Models\Staff::where('branch_id', $branch_id)->count();
    if ($total_staff === 0) {
        $total_staff = User::where('branch_id', $branch_id)->count();
    }
    
    $tz = 'Asia/Karachi';
    $todayStart = Carbon::now($tz)->startOfDay()->timezone('UTC');
    $todayEnd = Carbon::now($tz)->endOfDay()->timezone('UTC');

    $branchQuery = \App\Models\Order::where('branch_id', $branch_id);
    $today_sale = (clone $branchQuery)->whereNotIn('order_status', ['cancelled'])
                                      ->whereBetween('created_at', [$todayStart, $todayEnd])
                                      ->sum('total_amount');
    $pending_orders = (clone $branchQuery)->where('order_status', 'pending')->count();

    // 2. Sales Chart Data (Last 7 Days, Pakistan timezone)
    $sales_data = collect();
    for ($i = 6; $i >= 0; $i--) {
        $dayStart = Carbon::now($tz)->subDays($i)->startOfDay()->timezone('UTC');
        $dayEnd = Carbon::now($tz)->subDays($i)->endOfDay()->timezone('UTC');
        $total = \App\Models\Order::where('branch_id', $branch_id)
            ->where('order_status', 'delivered')
            ->whereBetween('created_at', [$dayStart, $dayEnd])
            ->sum('total_amount');

        $sales_data->push((object) [
            'date'  => Carbon::now($tz)->subDays($i)->format('Y-m-d'),
            'total' => $total,
        ]);
    }

    // 3. Staff with Roles (Based on your staffs table)
    $staff_members = \App\Models\Staff::with('user')
        ->where('branch_id', $branch_id)
        ->latest()
        ->get();

    // 4. Assigned Areas & Delivery Fees
    $branch = \App\Models\Branch::find($branch_id);
    $areaIds = [];
    if ($branch && $branch->area_id) {
        $decoded = is_array($branch->area_id) ? $branch->area_id : json_decode($branch->area_id, true);
        $areaIds = is_array($decoded) ? $decoded : [];
    }

    $assigned_areas = \App\Models\RestaurantArea::with('area.city')
        ->where('restaurant_id', $restaurant_id)
        ->when(!empty($areaIds), function ($q) use ($areaIds) {
            $q->whereIn('area_id', $areaIds);
        }, function ($q) use ($branch) {
            if ($branch && $branch->city_id) {
                $q->whereHas('area', function ($areaQuery) use ($branch) {
                    $areaQuery->where('city_id', $branch->city_id);
                });
            }
        })
        ->get();

    $total_areas = $assigned_areas->count();
    $total_cities = $assigned_areas->pluck('area.city_id')->unique()->count();

    // 5. Recent Orders
    $recent_orders = (clone $branchQuery)->latest()->take(10)->get();

    // 6. Category Breakdown
    $categories_list = \App\Models\Category::withCount('products')
        ->where('restaurant_id', $restaurant_id)
        ->get();

    return view('restourent.branch.branch_dashboards', compact(
        'total_categories', 'total_products', 'today_sale', 'pending_orders', 
        'recent_orders', 'assigned_areas', 'total_cities', 'total_areas',
        'staff_members', 'total_staff', 'sales_data', 'categories_list'
    ));
}
public function admindashboard() 
{  
    
      $user = auth()->user();

   

    if ($user->hasRole('Restaurant')) {
        return redirect()->route('restaurant.dashboard');
    }

    if ($user->hasRole('branch')) {
        return redirect()->route('branch.dashboard');
    }
    // dd(auth()->.user()->getRoleNames());
    // Total Restaurants counts
    $total_restaurants = \App\Models\Restaurant::count();

    // Total Plans available
    $total_plans = \App\Models\Plan::count();

    // Active Subscriptions
    $active_subscriptions = \App\Models\Subscription::where('status', 'active')->count();

    // Pending/Trial Subscriptions (Aapki migration mein trial default hai)
    $pending_subscriptions = \App\Models\Subscription::where('status', 'trial')->count();

    // Total Revenue (Monthly price ka sum jo active subscriptions se aa raha hai)
    // Hum Join use karenge taake Plans table se price utha sakein
    $total_subscription_revenue = \App\Models\Subscription::where('subscriptions.status', 'active')
        ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
        ->sum('plans.price_monthly');

    // Recent 5 Subscription Requests (Real Data for Table)
    $recent_requests = \App\Models\Subscription::with(['restaurant', 'plan'])
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'total_restaurants', 
        'total_plans', 
        'active_subscriptions', 
        'pending_subscriptions',
        'total_subscription_revenue',
        'recent_requests'
    ));
}

public function riderdashboard()
{
    $riderId = auth()->id();

    $orders = Order::with(['items', 'branch', 'restaurant'])
        ->where('rider_id', $riderId)
        ->where('order_status', 'dispatched') 
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($order) {
            // Har order ke liye professional receipt data prepare karein
            $order->receipt_data = [
                'restaurant_name' => $order->restaurant?->name ?? 'Our Restaurant',
                'branch_name'     => $order->branch?->name ?? 'Main Branch',
                'branch_phone'    => $order->branch?->phone ?? 'N/A',
                'order_id'        => $order->id,
                'date'            => $order->created_at?->format('d-M-Y H:i') ?? '',
                'delivery_name'   => $order->delivery_name ?? 'Walk-in Customer',
                'delivery_phone'         => $order->delivery_phone ?? 'N/A',
                'delivery_address'         => $order->delivery_address ?? 'N/A',
                'rider_name'      => auth()->user()->name,
                'total_amount'    => number_format($order->total_amount, 2),
                'items'           => $order->items->map(fn($i) => [
                    'name'  => $i->product_name, 
                    'qty'   => $i->quantity, 
                    'price' => $i->price
                ])
            ];
            return $order;
        });

    $completedToday = Order::where('rider_id', $riderId)
        ->where('order_status', 'delivered')
        ->whereDate('updated_at', today())
        ->count();

    return view('restourent.rider.dashboard', compact('orders', 'completedToday'));
}

    // AJAX update order status
 

    public function waiterdashboard()
{$user = auth()->user();
    // Jo bhi ID available ho (Branch ya Restaurant) usay filter ke liye use karein
    $branchId = $user->branch_id;
    $restaurantId = $user->restaurant_id;

    $tables = Table::where('branch_id', $branchId)->get();

    // Categories fetch karte waqt dono check karein
    $categories = \App\Models\Category::where(function($query) use ( $restaurantId) {
       
        if ($restaurantId) $query->orWhere('restaurant_id', $restaurantId);
    })->available()->get();

    $stats = [
        'available' => $tables->where('status', 'available')->count(),
        'occupied'  => $tables->where('status', 'occupied')->count(),
        'booked'    => $tables->where('status', 'booked')->count(),
    ];

    return view('restourent.waiter.dashboard', compact('tables', 'stats', 'categories'));
}
public function getProductsByCategory($categoryId)
{
    $query = Product::where('restaurant_id', auth()->user()->restaurant_id)
        ->availableForSale();
    
    if($categoryId !== 'all'){
        $query->where('category_id', $categoryId);
    }
    
    $products = $query->get();
    
    return response()->json($products);
}


// function cashierdashboard(){
    
// }
public function cashierdashboard()
{
    $cashierId = auth()->id();
    $today = today();

    // 1. Aaj ki Total Sales (Sirf is cashier ki)
    $todaySales = Order::where('waiter_id', $cashierId) // Aapke schema ke mutabiq
                        ->whereDate('created_at', $today)
                        ->where('payment_status', 'paid')
                        ->sum('total_amount');

    // 2. Aaj ke Total Orders
    $orderCount = Order::where('waiter_id', $cashierId)
                        ->whereDate('created_at', $today)
                        ->count();

    // 3. Pending Online Orders (Puri branch ke liye taake cashier accept kare)
    $pendingOrders = Order::where('branch_id', auth()->user()->branch_id)
                          ->where('order_status', 'pending')
                          ->where('order_source', 'website')
                          ->with('items')
                          ->latest()
                          ->take(5)
                          ->get();

    return view('restourent.cashier.dashboard', compact('todaySales', 'orderCount', 'pendingOrders'));
}

public function ketchendashboard()
{
    $branchId = auth()->user()->branch_id;
    $today = today();

    // 1. New Orders (Jo abhi accept hue hain aur pakaana shuru nahi hue)
    // Status: 'accepted'
    $newOrders = Order::where('branch_id', $branchId)
                        ->where('order_status', 'accepted')
                        ->with(['items', 'table'])
                        ->orderBy('created_at', 'asc') // FIFO (First In First Out)
                        ->get();

    // 2. Preparing Orders (Jo abhi choolhe par hain)
    // Status: 'preparing'
    $preparingOrders = Order::where('branch_id', $branchId)
                        ->where('order_status', 'preparing')
                        ->with(['items', 'table'])
                        ->get();

    // 3. Kitchen Stats (Summary Cards ke liye)
    $stats = [
        'pending_count'   => $newOrders->count(),
        'preparing_count' => $preparingOrders->count(),
        'completed_today' => Order::where('branch_id', $branchId)
                                    ->whereDate('created_at', $today)
                                    ->whereIn('order_status', ['ready', 'dispatched', 'delivered'])
                                    ->count(),
    ];

    return view('restourent.kitchen.dashboard', compact('newOrders', 'preparingOrders', 'stats'));
}



public function updateStatus(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'status'   => 'required|in:delivered',
    ]);

    $order = Order::where('id', $request->order_id)
                  ->where('rider_id', auth()->id())
                  ->first();

    if (!$order) {
        return response()->json(['status' => 'error', 'message' => 'Order not assigned to you.'], 403);
    }

    // DB Transaction start karte hain taake dono tables (Order & Payment) sath update hon
    \DB::transaction(function () use ($order) {
        // 1. Order status update karein
        $order->update([
            'order_status' => 'delivered',
            'payment_status' => 'paid'
        ]);

        // 2. Payments table mein entry karein (Aapki Migration ke mutabiq)
        \App\Models\Payment::create([
            'order_id'      => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'branch_id'     => $order->branch_id,
            'amount'        => $order->total_amount,
            'method'        => $order->payment_method ?? 'cash', // Cash on Delivery
            'status'        => 'success',
            'transaction_id' => 'TRX-' . strtoupper(uniqid()), // Unique ID generate karein
        ]);
    });

    return response()->json([
        'status' => 'success',
        'message' => 'Order delivered and payment recorded!'
    ]);
}


// BranchdashboardsController.php ya WaiterController.php mein
public function completeOrder(Request $request) {
    $order = Order::find($request->order_id);
    
    if($order) {
        // 1. Order status update karein
        $order->update([
            'order_status' => 'served', // ya 'delivered'
            'payment_status' => 'paid'
        ]);

        // 2. Table ko wapas available karein
        if($order->table_id) {
            Table::where('id', $order->table_id)->update([
                'status' => 'available',
                'customer_name' => null,
                'customer_phone' => null
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'Order Completed & Table is now Available!']);
    }
    
    return response()->json(['status' => 'error', 'message' => 'Order not found']);
}
}
