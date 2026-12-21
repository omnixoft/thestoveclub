<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\RestaurantBanner;
use App\Models\Product;
use App\Models\City;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\WebsiteCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
//     public function domain($domain)
// {
//     // 1. Restaurant find karein
//  $restaurant = \App\Models\Restaurant::with('integration')
//         ->where('domain', $domain)
//         ->first();
//     // 2. Agar restaurant nahi mila
//     if (!$restaurant) {
//         abort(404, 'Restaurant not found');
//     }

//     // 3. Subscription / status check
//     if ($restaurant->status !== 'active') {
//         return view('restourent.website.expired');
//     }

//     // 4. Sirf isi restaurant ka data lao
//   $Product = Product::with(['category', 'subcategory', 'addons']) // 'subcategory' add kiya
//     ->where('restaurant_id', $restaurant->id)
//     ->latest()
//     ->get();

// // Categories ke saath unki subcategories bhi le aayein (if relation exists)
//     $Category = Category::with('subcategory')
//         ->where('restaurant_id', $restaurant->id)
//         ->get();
//         $Banner = RestaurantBanner::where('restaurant_id', $restaurant->id)->get();
//     // dd($Banner);    // 5. View return
//         $cities = City::where('restaurant_id',$restaurant->id )->get();

//         return view(
//             'restourent.website.index',
//             compact('restaurant', 'Banner', 'Category', 'Product','cities')
//         );
// }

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

    if (!$restaurant) {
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




// public function checkout($domain)
// {
//     // 1. Restaurant fetch karein (Agar domain galat ho to automatically 404 show hoga)
//     $restaurant = \App\Models\Restaurant::where('domain', $domain)->firstOrFail();

//     // 2. Session se cart uthayein (Agar cart nahi hai to empty array le lein)
//     $cart = session()->get('cart', []);

//     // dd($cart);
//     // 3. Collection methods use karein (Ye foreach se zyada fast aur clean hai)
//     // Hum check kar rahe hain ke kya cart mein is restaurant_id ka koi item hai
//     $hasItems = collect($cart)->contains('restaurant_id', $restaurant->id);

//     // 4. Validation Check
//     if (!$hasItems) {
//         return redirect()->route('restaurant.home')
//                          ->with('error', 'Aapka cart khali hai! Pehle kuch add karein.');
//     }

//     // 5. Checkout View Return karein
//     return view('restourent.website.checkout', compact('restaurant', 'domain', 'cart'));
// }
 /**
     * Show the form for creating a new resource.
     */
     public function create()
    {// $userId = Auth::id();
      
      return  view("restourent.persnalinfo.create");
    }



      

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Restaurant $restaurant)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Restaurant $restaurant)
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Restaurant $restaurant)
    {
        //
    }


    public function updateIntegrations(Request $request) {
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
            'message' => 'Settings Updated Successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
// OrderController.php
function checkNewOrders() {

    $restaurant_id = auth()->user()->restaurant_id;



    // Sirf wo orders jo pichle 1 minute (ya 30 seconds) mein aaye hon

    $newOrders = Order::where('restaurant_id', $restaurant_id)

                      ->where('created_at', '>=', now()->subSeconds(30)) 

                      ->get();



    return response()->json([

        'count' => $newOrders->count(),

        'orders' => $newOrders

    ]);

}
}
