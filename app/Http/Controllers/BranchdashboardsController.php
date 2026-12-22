<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BranchdashboardsController extends Controller
{
    public function getOrderCount()
    {
        if (! auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $branch_id = auth()->user()->branch_id;
        $pendingCount = \App\Models\Order::where('branch_id', $branch_id)
            ->where('order_status', 'pending')
            ->count();

        return response()->json(['pending_count' => $pendingCount]);
    }

    public function dashboard()
    {

        $user = auth()->user();

        if ($user->hasRole('super-admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('Restaurant')) {
            return redirect()->route('restaurant.dashboard');
        }

        $restaurant_id = $user->restaurant_id;
        $branch_id = $user->branch_id;

        // 1. Basic Stats
        $total_categories = \App\Models\Category::where('restaurant_id', $restaurant_id)->count();
        $total_products = \App\Models\Product::where('restaurant_id', $restaurant_id)->count();
        $total_staff = \App\Models\Staff::where('branch_id', $branch_id)->count();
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
                'date' => Carbon::now($tz)->subDays($i)->format('Y-m-d'),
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
            ->when(! empty($areaIds), function ($q) use ($areaIds) {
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

    // AJAX update order status

    // BranchdashboardsController.php ya WaiterController.php mein
}
