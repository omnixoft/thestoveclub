<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantBanner;
use App\Support\WebsiteCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function domain()
    {
        return $this->renderStorefrontPage('restourent.website.index');
    }

    public function menu()
    {
        return $this->renderStorefrontPage('restourent.website.menu');
    }

    public function about()
    {
        return $this->renderStorefrontPage('restourent.website.about');
    }

    public function contact()
    {
        return $this->renderStorefrontPage('restourent.website.contact');
    }

    private function renderStorefrontPage(string $view)
    {
        $restaurant = \App\Models\Restaurant::with('integration')
            ->first();

        if (! $restaurant) {
            abort(404, 'Restaurant not found');
        }

        if ($restaurant->status !== 'active') {
            return view('restourent.website.expired');
        }

        $homeData = Cache::remember(
            WebsiteCache::homepageKey($restaurant->id),
            now()->addMinutes(10),
            fn () => $this->buildHomepageData($restaurant)
        );

        return view($view, array_merge(
            ['restaurant' => $restaurant],
            $homeData
        ));
    }

    private function buildHomepageData(Restaurant $restaurant): array
    {
        $Product = Product::with(['category:id,name,status', 'subcategory:id,name', 'addons:id,product_id,name,price'])
            ->select('id', 'restaurant_id', 'category_id', 'subcategory_id', 'name', 'price', 'description', 'image', 'variants', 'options', 'is_available')
            ->where('restaurant_id', $restaurant->id)
            ->availableForSale()
            ->orderBy('name')
            ->get();

        $Category = Category::select('id', 'restaurant_id', 'name', 'image', 'sort_order', 'status')
            ->where('restaurant_id', $restaurant->id)
            ->available()
            ->orderBy('sort_order', 'asc')
            ->get();

        $Banner = RestaurantBanner::where('restaurant_id', $restaurant->id)->get();
        $cities = City::where('restaurant_id', $restaurant->id)->get(['id', 'name', 'restaurant_id']);
        $allAreas = \App\Models\Area::with(['city:id,name', 'restaurantArea'])
            ->where('restaurant_id', $restaurant->id)
            ->orderBy('name')
            ->get();
        $branches = \App\Models\Branch::where('restaurant_id', $restaurant->id)->get(['id', 'name', 'location', 'area_id', 'restaurant_id', 'opening_time', 'closing_time', 'extra_delivery_fee', 'is_closed', 'close_reason']);

        $popularProductIds = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.restaurant_id', $restaurant->id)
            ->whereNotNull('order_items.product_id')
            ->select('order_items.product_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('order_items.product_id')
            ->orderByDesc('order_count')
            ->limit(10)
            ->pluck('product_id');

        $popularProducts = $popularProductIds->isEmpty()
            ? collect()
            : Product::with(['addons:id,product_id,name,price'])
                ->select('id', 'restaurant_id', 'category_id', 'subcategory_id', 'name', 'price', 'description', 'image', 'variants', 'options', 'is_available')
                ->whereIn('id', $popularProductIds)
                ->where('restaurant_id', $restaurant->id)
                ->availableForSale()
                ->get()
                ->sortBy(fn ($model) => $popularProductIds->search($model->id));

        $productsByCategory = $Product->groupBy('category_id');

        $productsCatalog = $Product->mapWithKeys(function ($p) {
            return [$p->id => [
                'id' => $p->id,
                'name' => $p->name,
                'price' => (float) $p->price,
                'image' => $p->image,
                'description' => $p->description,
                'category_id' => $p->category_id,
                'variants' => $p->variants ?? [],
                'options' => $p->options ?? [],
                'addons' => collect($p->addons)->map(fn ($a) => [
                    'id' => $a->id,
                    'name' => $a->name,
                    'price' => (float) $a->price,
                ])->values()->all(),
            ]];
        });

        return compact('Product', 'Category', 'Banner', 'cities', 'allAreas', 'branches', 'popularProducts', 'productsByCategory', 'productsCatalog');
    }

    //     // 2. Session se cart uthayein (Agar cart nahi hai to empty array le lein)
    //     $cart = session()->get('cart', []);

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {// $userId = Auth::id();

        return view('restourent.persnalinfo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Restaurant $restaurant)
    {
        //
    }

    public function updateIntegrations(Request $request)
    {
        $request->validate([
            'stripe_key' => 'nullable',
            'stripe_secret' => 'nullable',
            'fb_pixel_id' => 'nullable',
            'instagram_social_link' => 'nullable|string|max:255',
            'facebook_social_link' => 'nullable|string|max:255',
            'youtube_social_link' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        try {
            $restaurant = auth()->user()->restaurant;

            $restaurant->instagram_social_link = trim((string) $request->input('instagram_social_link', '')) ?: null;
            $restaurant->facebook_social_link = trim((string) $request->input('facebook_social_link', '')) ?: null;
            $restaurant->youtube_social_link = trim((string) $request->input('youtube_social_link', '')) ?: null;
            if ($request->filled('phone')) {
                $restaurant->phone = trim((string) $request->input('phone'));
            }
            $restaurant->save();

            $restaurant->integration()->updateOrCreate(
                ['restaurant_id' => $restaurant->id],
                [
                    'stripe_key' => $request->stripe_key,
                    'stripe_secret' => $request->stripe_secret,
                    'fb_pixel_id' => trim($request->fb_pixel_id ?? ''),
                ]
            );

            // AJAX ke liye JSON response bhejain
            return response()->json([
                'status' => 'success',
                'message' => 'Settings Updated Successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // OrderController.php
    public function checkNewOrders()
    {

        $restaurant_id = auth()->user()->restaurant_id;

        // Sirf wo orders jo pichle 1 minute (ya 30 seconds) mein aaye hon

        $newOrders = Order::where('restaurant_id', $restaurant_id)
            ->where('created_at', '>=', now()->subSeconds(30))
            ->get();

        return response()->json([

            'count' => $newOrders->count(),

            'orders' => $newOrders,

        ]);

    }
}
