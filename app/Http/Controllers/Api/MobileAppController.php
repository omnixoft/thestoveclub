<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderController;
use App\Models\Area;
use App\Models\Branch;
use App\Models\Category;
use App\Models\City;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantArea;
use App\Models\RestaurantBanner;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class MobileAppController extends Controller
{
    public function restaurant(): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        return $this->ok($this->formatRestaurant($restaurant));
    }

    public function home(): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        $products = Product::with(['addons:id,product_id,name,price'])
            ->select('id', 'restaurant_id', 'category_id', 'subcategory_id', 'name', 'price', 'description', 'image', 'variants', 'options', 'is_available', 'veg_nonveg')
            ->where('restaurant_id', $restaurant->id)
            ->availableForSale()
            ->orderBy('name')
            ->get();

        $categories = Category::select('id', 'restaurant_id', 'name', 'image', 'sort_order', 'status')
            ->where('restaurant_id', $restaurant->id)
            ->available()
            ->orderBy('sort_order')
            ->get();

        $banners = RestaurantBanner::where('restaurant_id', $restaurant->id)->get();
        $cities = City::where('restaurant_id', $restaurant->id)->get(['id', 'name']);
        $branches = Branch::where('restaurant_id', $restaurant->id)->get(['id', 'name', 'Location']);

        $popularIds = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.restaurant_id', $restaurant->id)
            ->whereNotNull('order_items.product_id')
            ->select('order_items.product_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('order_items.product_id')
            ->orderByDesc('order_count')
            ->limit(10)
            ->pluck('product_id');

        $popularProducts = $popularIds->isEmpty()
            ? collect()
            : Product::with(['addons:id,product_id,name,price'])
                ->whereIn('id', $popularIds)
                ->where('restaurant_id', $restaurant->id)
                ->availableForSale()
                ->get()
                ->sortBy(fn ($p) => $popularIds->search($p->id))
                ->values();

        return $this->ok([
            'restaurant' => $this->formatRestaurant($restaurant),
            'banners' => $banners->map(fn ($b) => [
                'id' => (int) $b->id,
                'title' => '',
                'image' => $this->imageUrl('restaurant/banners/'.$b->image),
            ])->values(),
            'categories' => $categories->map(fn ($c) => [
                'id' => (int) $c->id,
                'name' => $c->name,
                'image' => $c->image ? $this->imageUrl('restaurant/categories/'.$c->image) : null,
                'sort_order' => (int) ($c->sort_order ?? 0),
            ])->values(),
            'products' => $products->map(fn ($p) => $this->formatProduct($p))->values(),
            'popular_products' => $popularProducts->map(fn ($p) => $this->formatProduct($p))->values(),
            'cities' => $cities->map(fn ($c) => [
                'id' => (int) $c->id,
                'name' => $c->name,
            ])->values(),
            'branches' => $branches->map(fn ($b) => [
                'id' => (int) $b->id,
                'name' => $b->name,
                'location' => $b->Location ?? '',
            ])->values(),
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        $query = Product::with(['addons:id,product_id,name,price'])
            ->where('restaurant_id', $restaurant->id)
            ->availableForSale();

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $products = $query->orderBy('name')->get();

        return $this->ok($products->map(fn ($p) => $this->formatProduct($p))->values());
    }

    public function product(int $id): JsonResponse
    {
        $product = Product::with(['addons:id,product_id,name,price'])
            ->where('id', $id)
            ->where('is_available', 1)
            ->first();

        if (! $product) {
            return $this->fail('Product not found', 404);
        }

        return $this->ok($this->formatProduct($product));
    }

    public function cities(): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        return $this->ok(
            City::where('restaurant_id', $restaurant->id)->get(['id', 'name'])
        );
    }

    public function areas(int $cityId): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        $areas = Area::query()
            ->select('areas.id', 'areas.name', 'restaurant_areas.delivery_fee', 'restaurant_areas.duration')
            ->join('restaurant_areas', 'restaurant_areas.area_id', '=', 'areas.id')
            ->where('areas.city_id', $cityId)
            ->where('restaurant_areas.restaurant_id', $restaurant->id)
            ->orderBy('areas.name')
            ->get()
            ->map(fn ($a) => [
                'id' => (int) $a->id,
                'name' => $a->name,
                'delivery_fee' => (float) ($a->delivery_fee ?? 0),
                'delivery_time' => $a->duration ?? $a->delivery_time ?? '30-45 Mins',
            ]);

        return $this->ok($areas);
    }

    public function deliveryFee(int $areaId): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        $row = RestaurantArea::where('restaurant_id', $restaurant->id)
            ->where('area_id', $areaId)
            ->first();

        return $this->ok([
            'delivery_fee' => (float) ($row->delivery_fee ?? 0),
            'delivery_time' => $row->delivery_time ?? $row->duration ?? '30-45 Mins',
        ]);
    }

    public function branches(): JsonResponse
    {
        $restaurant = $this->activeRestaurant();
        if (! $restaurant) {
            return $this->fail('Restaurant not found', 404);
        }

        return $this->ok(
            Branch::where('restaurant_id', $restaurant->id)
                ->get(['id', 'name', 'Location'])
                ->map(fn ($b) => [
                    'id' => $b->id,
                    'name' => $b->name,
                    'location' => $b->Location ?? '',
                ])
        );
    }

    public function placeOrder(Request $request, OrderController $orderController): JsonResponse
    {
        try {
            $restaurant = $this->activeRestaurant();
            if ($restaurant) {
                $timing = $this->validateRestaurantTiming($restaurant);
                if ($timing !== null) {
                    return response()->json([
                        'success' => false,
                        'status' => 'time_error',
                        'message' => $timing,
                    ], 422);
                }
            }

            $items = $request->input('items', []);
            if (is_array($items)) {
                foreach ($items as $i => $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    foreach (['variant', 'option', 'addons'] as $field) {
                        if (isset($item[$field]) && is_array($item[$field])) {
                            $items[$i][$field] = json_encode($item[$field]);
                        }
                    }
                    if (isset($item['price'])) {
                        $items[$i]['price'] = (float) $item['price'];
                    }
                    if (isset($item['qty'])) {
                        $items[$i]['qty'] = (int) $item['qty'];
                    }
                }
                $request->merge(['items' => $items]);
            }

            $request->merge([
                'payment_method' => $request->input('payment_method', 'cod') === 'stripe' ? 'stripe' : 'cod',
                'order_type' => $request->input('order_type', 'delivery'),
                'order_source' => 'mobile',
            ]);

            $response = $orderController->store($request);

            if ($response->getStatusCode() >= 400) {
                $payload = $response->getData(true);

                return response()->json([
                    'success' => false,
                    'message' => $payload['message'] ?? $payload['error'] ?? 'Order failed',
                    'errors' => $payload['errors'] ?? null,
                ], $response->getStatusCode());
            }

            $payload = $response->getData(true);

            return response()->json(array_merge(['success' => true], $payload));
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'We could not place your order. Please try again.',
            ], 500);
        }
    }

    public function areasCoords(): JsonResponse
    {
        try {
            if (! Schema::hasColumn('areas', 'latitude')
                || ! Schema::hasColumn('areas', 'longitude')) {
                return $this->ok([]);
            }

            $areas = Area::query()
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get(['id', 'name', 'city_id', 'latitude', 'longitude']);

            return $this->ok($areas);
        } catch (\Throwable $e) {
            return $this->ok([]);
        }
    }

    public function ordersByPhone(Request $request): JsonResponse
    {
        $phone = trim((string) $request->query('phone', ''));
        if ($phone === '') {
            return $this->fail('Phone is required', 422);
        }

        $normalized = $this->normalizePhone($phone);
        if (strlen($normalized) < 10) {
            return $this->fail('Enter a valid phone number', 422);
        }
        $restaurant = $this->activeRestaurant();

        $query = Order::query()->latest();
        if ($restaurant) {
            $query->where('restaurant_id', $restaurant->id);
        }

        // Candidate rows by last digits, then exact normalized comparison.
        $query->where('delivery_phone', 'like', '%'.substr($normalized, -10).'%');

        $orders = $query->limit(100)->get([
            'unique_order_id',
            'order_status',
            'payment_status',
            'order_type',
            'subtotal',
            'delivery_charges',
            'total_amount',
            'delivery_name',
            'delivery_phone',
            'full_address',
            'created_at',
        ]);

        $orders = $orders
            ->filter(fn ($order) => $this->normalizePhone($order->delivery_phone) === $normalized)
            ->take(40)
            ->values();

        return $this->ok($orders->map(fn ($order) => [
            'order_id' => $order->unique_order_id,
            'status' => $order->order_status,
            'payment_status' => $order->payment_status,
            'order_type' => $order->order_type,
            'subtotal' => (float) $order->subtotal,
            'delivery_charges' => (float) $order->delivery_charges,
            'total' => (float) $order->total_amount,
            'customer_name' => $order->delivery_name,
            'customer_phone' => $order->delivery_phone,
            'address' => $order->full_address,
            'created_at' => optional($order->created_at)?->timezone('Asia/Karachi')->format('d M Y, h:i A'),
        ])->values());
    }

    public function trackOrder(Request $request, string $orderId): JsonResponse
    {
        $order = Order::with(['items', 'branch.restaurant', 'area.city'])
            ->where('unique_order_id', $orderId)
            ->first();
        if (! $order) {
            return $this->fail('Order not found', 404);
        }

        if ($request->filled('phone')
            && $this->normalizePhone($order->delivery_phone) !== $this->normalizePhone($request->query('phone'))) {
            return $this->fail('Order not found', 404);
        }

        $branch = $order->branch;
        $restaurant = $branch?->restaurant ?? $this->activeRestaurant();

        return $this->ok([
            'order_id' => $order->unique_order_id,
            'status' => $order->order_status,
            'payment_status' => $order->payment_status,
            'order_type' => $order->order_type,
            'subtotal' => (float) $order->subtotal,
            'delivery_charges' => (float) ($order->delivery_charges ?? 0),
            'delivery_fee' => (float) ($order->delivery_charges ?? 0),
            'total' => (float) $order->total_amount,
            'customer_name' => $order->delivery_name,
            'customer_phone' => $order->delivery_phone,
            'address' => $order->full_address ?? $order->delivery_address,
            'area_name' => $order->area?->name,
            'city_name' => $order->area?->city?->name,
            'restaurant_name' => $restaurant->name ?? 'The Stove Club',
            'branch_name' => $branch?->name ?? 'Main Branch',
            'rider_name' => $order->rider_name,
            'rider_location' => $this->riderLocation($order),
            'created_at' => optional($order->created_at)?->timezone('Asia/Karachi')->format('d M Y, h:i A'),
            'items' => $order->items->map(function ($item) {
                $variantName = '';
                $variant = $item->variant;
                if (is_string($variant) && $variant !== '' && $variant !== '[]' && $variant !== 'null') {
                    $decoded = json_decode($variant, true);
                    if (is_array($decoded)) {
                        $variantName = $decoded['name'] ?? '';
                    } else {
                        $variantName = trim(str_replace(['[', ']', '"'], '', $variant));
                    }
                } elseif (is_array($variant)) {
                    $variantName = $variant['name'] ?? '';
                }

                return [
                    'item_name_snapshot' => $item->item_name_snapshot,
                    'name' => $item->item_name_snapshot,
                    'price_snapshot' => (float) $item->price_snapshot,
                    'price' => (float) $item->price_snapshot,
                    'quantity' => (int) $item->quantity,
                    'qty' => (int) $item->quantity,
                    'total_price' => (float) $item->total_price,
                    'variant' => $variantName,
                    'addons' => $item->addons,
                ];
            })->values(),
        ]);
    }

    private function riderLocation(Order $order): ?array
    {
        if ($order->order_status !== 'dispatched' || ! $order->rider_id) {
            return null;
        }
        $rider = User::find($order->rider_id);
        if (! $rider || $rider->last_latitude === null || $rider->last_longitude === null) {
            return null;
        }

        return [
            'latitude' => (float) $rider->last_latitude,
            'longitude' => (float) $rider->last_longitude,
            'updated_at' => optional($rider->location_updated_at)?->toIso8601String(),
        ];
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($digits, '92')) {
            $digits = '0'.substr($digits, 2);
        }

        return $digits;
    }

    private function activeRestaurant(): ?Restaurant
    {
        return Restaurant::where('status', 'active')->orderBy('created_at')->first();
    }

    private function formatRestaurant(Restaurant $restaurant): array
    {
        $open = $restaurant->opening_time;
        $close = $restaurant->closing_time;
        $openLabel = $open ? date('h:i A', strtotime($open)) : null;
        $closeLabel = $close ? date('h:i A', strtotime($close)) : null;

        return [
            'id' => $restaurant->id,
            'name' => $restaurant->name,
            'logo' => $this->imageUrl('restaurant/logos/'.$restaurant->logo),
            'phone' => $restaurant->phone ?? '',
            'email' => $restaurant->email ?? '',
            'address' => $restaurant->address ?? '',
            'currency' => 'PKR',
            'is_closed' => (int) ($restaurant->is_closed ?? 0) === 1,
            'opening_time' => $open,
            'closing_time' => $close,
            'opening_label' => $openLabel,
            'closing_label' => $closeLabel,
            'hours_label' => ($openLabel && $closeLabel) ? ($openLabel.' - '.$closeLabel) : null,
            'off_until' => $restaurant->off_until,
            'closed_from' => $restaurant->closed_from,
            'is_accepting_orders' => $this->validateRestaurantTiming($restaurant) === null,
        ];
    }

    /** @return string|null error message when closed */
    private function validateRestaurantTiming(Restaurant $restaurant): ?string
    {
        if ((int) ($restaurant->is_closed ?? 0) === 1) {
            return 'Restaurant is temporarily closed. Please try again later.';
        }

        if (! empty($restaurant->off_until)) {
            try {
                $until = Carbon::parse($restaurant->off_until)->startOfDay();
                if (Carbon::now('Asia/Karachi')->startOfDay()->lte($until)) {
                    return 'Restaurant is temporarily closed until '.$until->format('d M Y').'.';
                }
            } catch (\Throwable $e) {
                // ignore parse errors
            }
        }

        date_default_timezone_set('Asia/Karachi');
        $currentTime = date('H:i:s');
        $openTime = $restaurant->opening_time;
        $closeTime = $restaurant->closing_time;

        if (is_null($openTime) || is_null($closeTime) || $openTime === '' || $closeTime === '') {
            return null;
        }

        // Normalize HH:MM → HH:MM:SS
        if (strlen($openTime) === 5) {
            $openTime .= ':00';
        }
        if (strlen($closeTime) === 5) {
            $closeTime .= ':00';
        }

        $canOrder = false;
        if ($openTime < $closeTime) {
            $canOrder = ($currentTime >= $openTime && $currentTime <= $closeTime);
        } else {
            $canOrder = ($currentTime >= $openTime || $currentTime <= $closeTime);
        }

        if (! $canOrder) {
            $open = date('h:i A', strtotime($openTime));
            $close = date('h:i A', strtotime($closeTime));

            return "Orders are only available between $open and $close.";
        }

        return null;
    }

    private function formatProduct(Product $product): array
    {
        return [
            'id' => (int) $product->id,
            'name' => $product->name,
            'description' => $product->description ?? '',
            'price' => (float) $product->price,
            'image' => $product->image
                ? $this->imageUrl('restaurant_images/product/'.$product->image)
                : null,
            'restaurant_id' => $product->restaurant_id,
            'category_id' => (int) $product->category_id,
            'subcategory_id' => $product->subcategory_id ? (int) $product->subcategory_id : null,
            'veg_nonveg' => $product->veg_nonveg ?? null,
            'is_available' => (bool) $product->is_available,
            'variants' => $this->normalizeVariants($product->variants),
            'options' => is_array($product->options) ? array_values($product->options) : [],
            'addons' => collect($product->addons)->map(fn ($a) => [
                'id' => (int) $a->id,
                'name' => $a->name,
                'price' => (float) $a->price,
            ])->values()->all(),
        ];
    }

    private function normalizeVariants(mixed $variants): array
    {
        if (! is_array($variants)) {
            return [];
        }

        return array_values(array_map(function ($variant) {
            if (! is_array($variant)) {
                return $variant;
            }

            return [
                'name' => (string) ($variant['name'] ?? ''),
                'price' => (float) ($variant['price'] ?? 0),
            ];
        }, $variants));
    }

    private function imageUrl(?string $relativePath): ?string
    {
        if (! $relativePath || $relativePath === '/') {
            return null;
        }

        return asset('public/'.ltrim($relativePath, '/'));
    }

    private function ok(mixed $data): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $data]);
    }

    private function fail(string $message, int $status = 400): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}
