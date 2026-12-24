<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantArea;
use App\Models\StaffAttendance;
use App\Models\Subscription;
use App\Models\User;
use App\Support\BusinessDay;
use Carbon\Carbon;

class BranchdashboardsController extends Controller
{
    public function dashboard()
    {

        $user = auth()->user();

        if ($user->hasRole('super-admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('Restaurant')) {
            return redirect()->route('restaurant.dashboard');
        }

        $branch = Branch::findOrFail($user->branch_id);
        $orders = fn () => Order::where('branch_id', $branch->id);

        $sales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::parse(BusinessDay::today())->subDays($i);
            $sales[$date->format('D')] = $orders()->completed()
                ->whereBetween('created_at', BusinessDay::range($date->toDateString()))->sum('total_amount');
        }

        $areaIds = is_array($branch->area_id) ? $branch->area_id : (json_decode((string) $branch->area_id, true) ?: []);

        return view('restourent.branch.branch_dashboards', [
            'branch' => $branch,
            'today_sale' => end($sales),
            'sales' => $sales,
            'unpaid' => $orders()->awaitingPayment()->sum('total_amount'),
            'pending_orders' => $orders()->where('order_status', 'pending')->count(),
            'open_orders' => $orders()->unfinished()->count(),
            'on_duty' => StaffAttendance::onDuty()->where('branch_id', $branch->id)->count(),
            'total_staff' => User::where('branch_id', $branch->id)->count(),
            'total_products' => Product::where('restaurant_id', $branch->restaurant_id)->count(),
            'recent_orders' => $orders()->latest()->limit(10)->get(),
            'delivery_areas' => RestaurantArea::with('area')->where('restaurant_id', $branch->restaurant_id)->whereIn('area_id', $areaIds)->get(),
        ]);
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
        // Total Restaurants counts
        $total_restaurants = Restaurant::count();

        // Total Plans available
        $total_plans = Plan::count();

        // Active Subscriptions
        $active_subscriptions = Subscription::where('status', 'active')->count();

        // Pending/Trial Subscriptions (Aapki migration mein trial default hai)
        $pending_subscriptions = Subscription::where('status', 'trial')->count();

        // Total Revenue (Monthly price ka sum jo active subscriptions se aa raha hai)
        // Hum Join use karenge taake Plans table se price utha sakein
        $total_subscription_revenue = Subscription::where('subscriptions.status', 'active')
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->sum('plans.price_monthly');

        // Recent 5 Subscription Requests (Real Data for Table)
        $recent_requests = Subscription::with(['restaurant', 'plan'])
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
}
