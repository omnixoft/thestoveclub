<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Order;
use Illuminate\Http\Request;

class RestaurantDashboardController extends Controller
{
    //     // 2. Revenue & Orders
    //     $baseQuery = \App\Models\Order::where('restaurant_id', $restaurant_id);

    //     // Shopify Style Metric: Average Order Value
    //     $avg_order_value = $total_orders_count > 0 ? ($total_revenue / $total_orders_count) : 0;

    public function dashboard()
    {

        $user = auth()->user();

        if ($user->hasRole('super-admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('branch')) {
            return redirect()->route('branch.dashboard');
        }

        $restaurant_id = $user->restaurant_id;

        // Restaurant ka data fetch karein (Opening/Closing time aur is_closed ke liye)
        $restaurant = \App\Models\Restaurant::find($restaurant_id);
        // 1. Basic Counts
        $total_branches = \App\Models\Branch::where('restaurant_id', $restaurant_id)->count();
        $total_products = \App\Models\Product::where('restaurant_id', $restaurant_id)->count();
        $total_categories = \App\Models\Category::where('restaurant_id', $restaurant_id)->count();
        $total_cities = \App\Models\City::where('restaurant_id', $restaurant_id)->count();
        $total_areas = \App\Models\Area::where('restaurant_id', $restaurant_id)->count();

        // 2. Revenue & Orders (include orders via branches if restaurant_id missing on old rows)
        $branchIds = \App\Models\Branch::where('restaurant_id', $restaurant_id)->pluck('id');
        $baseQuery = \App\Models\Order::where(function ($q) use ($restaurant_id, $branchIds) {
            $q->where('restaurant_id', $restaurant_id)
                ->orWhereIn('branch_id', $branchIds);
        });

        $total_revenue = (clone $baseQuery)->where('order_status', 'delivered')->sum('total_amount');
        $total_loss = (clone $baseQuery)->where('order_status', 'cancelled')->sum('total_amount');
        $total_orders_count = (clone $baseQuery)->where('order_status', 'delivered')->count();

        // Shopify Style Metric: Average Order Value
        $avg_order_value = $total_orders_count > 0 ? ($total_revenue / $total_orders_count) : 0;

        // 3. Order Composition (Delivery vs Takeaway)
        $delivery_count = (clone $baseQuery)->where('order_type', 'delivery')->count();
        $takeaway_count = (clone $baseQuery)->where('order_type', 'takeaway')->count();
        $total_orders = $delivery_count + $takeaway_count;

        $delivery_percent = $total_orders > 0 ? round(($delivery_count / $total_orders) * 100) : 0;
        $takeaway_percent = $total_orders > 0 ? round(($takeaway_count / $total_orders) * 100) : 0;

        // 4. Activity & Lists
        $recent_orders = (clone $baseQuery)->latest()->paginate(10);
        $active_branches = \App\Models\Branch::where('restaurant_id', $restaurant_id)->latest()->limit(5)->get();

        // 5. Chart Data (Last 7 Days)
        $salesData = [];
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subDays($i)->format('Y-m-d');
            $days[] = \Carbon\Carbon::now()->subDays($i)->format('D');
            $salesData[] = (clone $baseQuery)->whereDate('created_at', $date)
                ->where('order_status', 'delivered')->sum('total_amount');
        }
        // Branch-wise Sales (Only Delivered)
        $branchSales = Order::selectRaw('branch_id, SUM(total_amount) as total_revenue')
            ->with('branch:id,name')
            ->where(function ($q) use ($restaurant_id, $branchIds) {
                $q->where('restaurant_id', $restaurant_id)
                    ->orWhereIn('branch_id', $branchIds);
            })
            ->where('order_status', 'delivered')
            ->groupBy('branch_id')
            ->get();

        $areaSales = Order::selectRaw('area_id, SUM(total_amount) as total_revenue')
            ->with('area:id,name')
            ->where(function ($q) use ($restaurant_id, $branchIds) {
                $q->where('restaurant_id', $restaurant_id)
                    ->orWhereIn('branch_id', $branchIds);
            })
            ->where('order_status', 'delivered')
            ->groupBy('area_id')
            ->get();

        // Ab sare variables compact mein pass ho jayenge
        return view('restourent.restaurant_dashboards', compact('branchSales', 'areaSales', 'restaurant', 'user',
            'total_branches', 'total_products', 'total_categories', 'total_revenue',
            'total_loss', 'delivery_percent', 'takeaway_percent', 'salesData', 'days',
            'recent_orders', 'avg_order_value', 'total_cities', 'total_areas', 'active_branches'
        ));
    }

    /**
     * Manager ka status (Active/Deactive) toggle karne ke liye
     */
    public function updateAvailability(Request $request)
    {
        $user = auth()->user();
        $restaurant = $user?->restaurant_id
            ? \App\Models\Restaurant::find($user->restaurant_id)
            : \App\Models\Restaurant::first();

        if (! $restaurant) {
            return response()->json(['status' => 'error', 'message' => 'Restaurant not found'], 404);
        }

        $isClosed = (int) $request->input('is_closed', 0);
        $restaurant->is_closed = $isClosed;
        $restaurant->close_reason = $isClosed ? $request->input('close_reason') : null;
        if (! $isClosed) {
            $restaurant->closed_from = null;
            $restaurant->off_until = null;
        }
        $restaurant->save();

        return response()->json([
            'status' => 'success',
            'is_closed' => $restaurant->is_closed,
            'message' => $isClosed ? 'Store marked as Closed.' : 'Store is now Open.',
        ]);
    }

    public function themeSettings()
    {
        $user = auth()->user();
        $restaurant = $user?->restaurant_id
            ? \App\Models\Restaurant::find($user->restaurant_id)
            : \App\Models\Restaurant::first();

        $colors = $restaurant->theme_colors ?? [];

        return view('restourent.theme.index', compact('restaurant', 'colors'));
    }

    public function saveThemeSettings(Request $request)
    {
        $user = auth()->user();
        $restaurant = $user?->restaurant_id
            ? \App\Models\Restaurant::find($user->restaurant_id)
            : \App\Models\Restaurant::first();

        if (! $restaurant) {
            return response()->json(['status' => 'error', 'message' => 'Restaurant not found'], 404);
        }

        if ($request->boolean('reset')) {
            $restaurant->theme_colors = null;
            $restaurant->save();
            \App\Support\WebsiteCache::clearHomepage($restaurant->id);

            return response()->json(['status' => 'success', 'message' => 'Theme colors reset to default!']);
        }

        $allowedKeys = [
            'gold', 'gold_dark', 'ink', 'body', 'cream', 'sage', 'green', 'white', 'dark_bg', 'dark_surface',
            'admin_cream', 'admin_card', 'admin_ink', 'admin_gold', 'admin_green', 'admin_line',
        ];

        $colors = [];
        foreach ($allowedKeys as $k) {
            $val = trim((string) $request->input($k, ''));
            if ($val !== '' && preg_match('/^#[0-9a-fA-F]{3,8}$/', $val)) {
                $colors[$k] = $val;
            }
        }

        $restaurant->theme_colors = $colors;
        $restaurant->save();
        \App\Support\WebsiteCache::clearHomepage($restaurant->id);

        return response()->json(['status' => 'success', 'message' => 'Theme colors saved!']);
    }
}
