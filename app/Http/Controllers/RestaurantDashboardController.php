<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Branch;
use App\Models\Category;
use App\Models\City;
use App\Models\Order;
use App\Models\Product;
use App\Models\Restaurant;
use App\Support\BusinessDay;
use App\Support\WebsiteCache;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RestaurantDashboardController extends Controller
{
    public function dashboard()
    {

        $user = auth()->user();

        if ($user->hasRole('super-admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('branch')) {
            return redirect()->route('branch.dashboard');
        }

        $restaurant = Restaurant::findOrFail($user->restaurant_id);
        $orders = fn () => Order::visibleTo($user);
        $total_revenue = $orders()->completed()->sum('total_amount');

        $salesData = [];
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::parse(BusinessDay::today())->subDays($i);
            $days[] = $date->format('D');
            $salesData[] = $orders()->completed()->whereBetween('created_at', BusinessDay::range($date->toDateString()))->sum('total_amount');
        }

        return view('restourent.restaurant_dashboards', [
            'restaurant' => $restaurant,
            'user' => $user,
            'total_branches' => Branch::where('restaurant_id', $restaurant->id)->count(),
            'total_products' => Product::where('restaurant_id', $restaurant->id)->count(),
            'total_categories' => Category::where('restaurant_id', $restaurant->id)->count(),
            'total_cities' => City::where('restaurant_id', $restaurant->id)->count(),
            'total_areas' => Area::where('restaurant_id', $restaurant->id)->count(),
            'total_revenue' => $total_revenue,
            'today_sale' => end($salesData),
            'unpaid' => $orders()->awaitingPayment()->sum('total_amount'),
            'avg_order_value' => $orders()->completed()->avg('total_amount') ?? 0,
            'cancelled_amount' => $orders()->where('order_status', 'cancelled')->sum('total_amount'),
            'type_counts' => $orders()->selectRaw('order_type, COUNT(*) as total')->groupBy('order_type')->orderByDesc('total')->pluck('total', 'order_type'),
            'salesData' => $salesData,
            'days' => $days,
            'recent_orders' => $orders()->latest()->limit(10)->get(),
            'branchSales' => $orders()->completed()->selectRaw('branch_id, SUM(total_amount) as total_revenue')->with('branch')->groupBy('branch_id')->get(),
            'areaSales' => $orders()->completed()->selectRaw('area_id, SUM(total_amount) as total_revenue')->with('area:id,name')->groupBy('area_id')->orderByDesc('total_revenue')->get(),
        ]);
    }

    /**
     * Manager ka status (Active/Deactive) toggle karne ke liye
     */
    public function updateAvailability(Request $request)
    {
        $user = auth()->user();
        $restaurant = $user?->restaurant_id
            ? Restaurant::find($user->restaurant_id)
            : Restaurant::first();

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
        WebsiteCache::clearHomepage($restaurant->id);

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
            ? Restaurant::find($user->restaurant_id)
            : Restaurant::first();

        $colors = $restaurant->theme_colors ?? [];

        return view('restourent.theme.index', compact('restaurant', 'colors'));
    }

    public function saveThemeSettings(Request $request)
    {
        $user = auth()->user();
        $restaurant = $user?->restaurant_id
            ? Restaurant::find($user->restaurant_id)
            : Restaurant::first();

        if (! $restaurant) {
            return response()->json(['status' => 'error', 'message' => 'Restaurant not found'], 404);
        }

        if ($request->boolean('reset')) {
            $restaurant->theme_colors = null;
            $restaurant->save();
            WebsiteCache::clearHomepage($restaurant->id);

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
        WebsiteCache::clearHomepage($restaurant->id);

        return response()->json(['status' => 'success', 'message' => 'Theme colors saved!']);
    }
}
