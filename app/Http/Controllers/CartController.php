<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Helper function to get dynamic session key
    private function getCartKey($restaurant_id) {
        return 'cart_' . $restaurant_id;
    }

    private function resolveUnitPrice(Request $request): float
    {
        $quantity = max(1, (int) ($request->quantity ?? 1));
        $unitPrice = 0.0;

        if (is_array($request->variant) && isset($request->variant['price'])) {
            $unitPrice = (float) $request->variant['price'];
        } elseif ($request->filled('price')) {
            $unitPrice = (float) $request->price;
        }

        if (is_array($request->addons)) {
            foreach ($request->addons as $addon) {
                $unitPrice += (float) ($addon['price'] ?? 0);
            }
        }

        if ($unitPrice <= 0 && $request->filled('total_price')) {
            $unitPrice = (float) $request->total_price / $quantity;
        }

        return round($unitPrice, 2);
    }

//   public function addToCart(Request $request)
// {
//     $res_id = $request->restaurant_id;
//     $sessionKey = $this->getCartKey($res_id);
//     $cart = session()->get($sessionKey, []);

//     // 1. Unique Key Generate Karein (Product ID + Addons combination)
//     // Agar addons hain toh unki IDs ko string mein convert karke key banayenge
//     $addonSuffix = "";
//     if ($request->has('addons') && is_array($request->addons)) {
//         // IDs nikal kar sort karein taaki sequence se farq na pare
//         $addonIds = array_column($request->addons, 'id');
//         sort($addonIds);
//         $addonSuffix = '_' . implode('_', $addonIds);
//     }
    
//     // Final Unique ID (e.g., "15_2_4" matlab product 15 with addon 2 and 4)
//     $cartKey = $request->id . $addonSuffix;

//     // 2. Add to cart logic
//     if(isset($cart[$cartKey])) {
//         $cart[$cartKey]['quantity']++;
//     } else {
//         $cart[$cartKey] = [
//             "id" => $request->id,
//             "name" => $request->name,
//             "quantity" => 1,
//             "price" => $request->total_price ?? $request->price, // Addons mila kar jo price bani
//             "base_price" => $request->price,
//             "category_id" => $request->category_id,
//             "restaurant_id" => $res_id,
//             "image" => $request->image,
//             "addons" => $request->addons ?? [], // Selected addons array
//             "area_id" => $request->area_id // Location tracking
//         ];
//     }
    
//     session()->put($sessionKey, $cart);
    
//     return response()->json([
//         'status' => 'success', 
//         'cartCount' => array_sum(array_column($cart, 'quantity'))
//     ]);
// }
// public function addToCart(Request $request)
// {
//     $res_id = $request->restaurant_id;
//     $sessionKey = $this->getCartKey($res_id);
//     $cart = session()->get($sessionKey, []);

//     // Variant aur Option ko key ka hissa banayein
//     $vName = $request->variant['name'] ?? '';
//     $oName = $request->option ?? '';
    
//     $addonSuffix = "";
//     if ($request->has('addons') && is_array($request->addons)) {
//         $addonIds = array_column($request->addons, 'id');
//         sort($addonIds);
//         $addonSuffix = '_' . implode('_', $addonIds);
//     }
    
//     // Unique key like: 101_Half_Pepsi_5_8
//     $cartKey = $request->id . '_' . $vName . '_' . $oName . $addonSuffix;

//   if(isset($cart[$cartKey])) {
//         // Agar pehle se cart mein hai, toh nayi qty plus purani qty
//         $cart[$cartKey]['quantity'] += $request->quantity; 
//     } else {
//         $cart[$cartKey] = [
//             "id" => $request->id,
//             "name" => $request->name,
//             "quantity" => $request->quantity, // Hardcoded 1 ko hata kar ye likhein
//             "price" => (float) $request->total_price, 
//             "image" => $request->image,
//             "variant" => $request->variant,
//             "option" => $request->option,
//             "addons" => $request->addons ?? [],
//             "restaurant_id" => $request->restaurant_id
//         ];
//     }
    
//     session()->put($sessionKey, $cart);
    
//     return response()->json([
//         'status' => 'success', 
//         'cartCount' => array_sum(array_column($cart, 'quantity'))
//     ]);
// }

public function addToCart(Request $request)
{
    $res_id = $request->restaurant_id;
    if (!$res_id) {
        return response()->json(['error' => 'Restaurant ID is missing!'], 422);
    }
   $restaurant = \App\Models\Restaurant::find($res_id);

   $branch = null;
   if ($request->filled('branch_id')) {
       $branch = \App\Models\Branch::where('restaurant_id', $res_id)->find($request->branch_id);
   } else {
       $allBranches = \App\Models\Branch::where('restaurant_id', $res_id)->get();
       // Prefer any currently open branch so customers can always order if at least one branch is open
       $branch = $allBranches->first(fn ($b) => $b->isCurrentlyOpen()) ?? $allBranches->first();
   }

   if ($branch) {
       if ($branch->is_closed) {
           return response()->json([
               'status' => 'time_error',
               'message' => $branch->close_reason ?: "{$branch->name} is temporarily closed.",
           ]);
       }
       if (!$branch->isWithinOperatingHours()) {
           return response()->json([
               'status' => 'time_error',
               'message' => "{$branch->name} is currently closed. Ordering hours: {$branch->formattedHours()}.",
           ]);
       }
   } elseif ($restaurant) {
       date_default_timezone_set('Asia/Karachi');
       $currentTime = date('H:i:s');
       $openTime = '19:00:00';
       $closeTime = '02:00:00';
       if (!($currentTime >= $openTime || $currentTime <= $closeTime)) {
           return response()->json([
               'status' => 'time_error',
               'message' => "Ordering is only available between 7:00 PM and 2:00 AM.",
           ]);
       }
   }
    $sessionKey = $this->getCartKey($res_id);
    $cart = session()->get($sessionKey, []);

    // Variant aur Option ko key ka hissa banayein
    $vName = $request->variant['name'] ?? '';
    $oName = $request->option ?? '';
    
    $addonSuffix = "";
    if ($request->has('addons') && is_array($request->addons)) {
        $addonIds = array_column($request->addons, 'id');
        sort($addonIds);
        $addonSuffix = '_' . implode('_', $addonIds);
    }
    
    // Unique key like: 101_Half_Pepsi_5_8
    $cartKey = $request->id . '_' . $vName . '_' . $oName . $addonSuffix;
    $quantity = max(1, (int) ($request->quantity ?? 1));
    $unitPrice = $this->resolveUnitPrice($request);

   if(isset($cart[$cartKey])) {
        // Agar pehle se cart mein hai, toh nayi qty plus purani qty
        $cart[$cartKey]['quantity'] += $quantity;
        $cart[$cartKey]['price'] = $unitPrice;
        if ($request->filled('area_id')) {
            $cart[$cartKey]['area_id'] = $request->area_id;
        }
    } else {
        $cart[$cartKey] = [
            "id" => $request->id,
            "name" => $request->name,
            "quantity" => $quantity,
            "price" => $unitPrice,
            "image" => $request->image,
            "variant" => $request->variant,
            "option" => $request->option,
            "addons" => $request->addons ?? [],
            "instructions" => $request->instructions ?? null,
            "restaurant_id" => $request->restaurant_id,
            "area_id" => $request->area_id,
        ];
    }
    
    session()->put($sessionKey, $cart);
    $this->syncAbandonedCart($res_id, $cart);
    return response()->json([
        'status' => 'success', 
        'cartCount' => array_sum(array_column($cart, 'quantity'))
    ]);
}

    public function updateQuantity(Request $request)
    {
        $res_id = $request->restaurant_id; // Frontend se aana chahiye
        $sessionKey = $this->getCartKey($res_id);
        
        $cart = session()->get($sessionKey, []);
        if(isset($cart[$request->id])) {
            if($request->action == 'plus') {
                $cart[$request->id]['quantity']++;
            } else {
                if($cart[$request->id]['quantity'] > 1) {
                    $cart[$request->id]['quantity']--;
                } else {
                    unset($cart[$request->id]);
                }
            }
            session()->put($sessionKey, $cart);
        }
        return response()->json(['status' => 'success']);
    }

    public function getCartCount(Request $request)
    {
        $sessionKey = $this->getCartKey($request->restaurant_id);
        $cart = session()->get($sessionKey, []);
        // Quantity ka sum dikhana zyada professional hai
        $count = array_sum(array_column($cart, 'quantity'));
        return response()->json(['count' => $count]);
    }

    public function getCartDetails(Request $request)
    {
        $sessionKey = $this->getCartKey($request->restaurant_id);
        $cart = session()->get($sessionKey, []);
        return response()->json(['cart' => $cart]);
    }

    public function clearCart(Request $request)
    {
        $sessionKey = $this->getCartKey($request->restaurant_id);
        session()->forget($sessionKey);
        return response()->json(['status' => 'success', 'cartCount' => 0]);

       
    }


// public function checkout($domain)
// {
//     // 1. Restaurant ko domain se find karein
//     $restaurant = \App\Models\Restaurant::where('domain', $domain)->firstOrFail();

//     // 2. Dynamic Key nikaalein (Wahi jo baaki functions use kar rahe hain)
//     $sessionKey = $this->getCartKey($restaurant->id);

//     // 3. Us specific key se session data uthayein
//     $cart = session()->get($sessionKey, []);
//     //  dd($cart);

//     // 4. Check karein agar cart khali hai (Ab foreach loop ki zaroorat nahi)
//     if (empty($cart)) {
//         return redirect()->route('restaurant.home', ['domain' => $domain])
//                          ->with('error', 'Aapka cart khali hai! Pehle kuch add karein.');
//     }

//     // 5. Agar items hain, toh view dikhayein
//     return view('restourent.website.checkout', compact('restaurant', 'domain', 'cart'));
// }


// public function checkout($domain)
// {
//     // 1. Restaurant find karein
//     $restaurant = \App\Models\Restaurant::where('domain', $domain)->firstOrFail();

//     // 2. Cart data uthayein
//     $sessionKey = $this->getCartKey($restaurant->id);
//     $cart = session()->get($sessionKey, []);

//     if (empty($cart)) {
//         return redirect()->route('restaurant.home', ['domain' => $domain])
//                          ->with('error', 'Aapka cart khali hai!');
//     }

//     // 3. Dynamic Delivery Fee Logic using RestaurantArea Model
//     $firstItem = reset($cart); 
//     $areaId = $firstItem['area_id'] ?? null;
    
//     $deliveryFee = 0;
//     $areaName = "Not Selected";

//     if ($areaId) {
//         // Aapka RestaurantArea model use kar rahe hain
//         $resArea = \App\Models\RestaurantArea::with('area')
//                     ->where('restaurant_id', $restaurant->id)
//                     ->where('area_id', $areaId)
//                     ->first();

//         if ($resArea) {
//             $deliveryFee = $resArea->delivery_fee;
//             $areaName = $resArea->area->name; // BelongsTo relationship se name uthaya
//         }
//     }

//     return view('restourent.website.checkout', compact('restaurant', 'domain', 'cart', 'deliveryFee', 'areaName', 'areaId'));
// }

public function checkout()
{
    // 1. Restaurant find karein with integration (Stripe keys ke liye)
    $restaurant = \App\Models\Restaurant::with('integration')
                   
                    ->firstOrFail();

    // 2. Cart data uthayein
    $sessionKey = $this->getCartKey($restaurant->id);
    $cart = session()->get($sessionKey, []);

    if (empty($cart)) {
        return redirect()->route('restaurant.home')
                         ->with('error', 'Aapka cart khali hai!');
    }

    // 3. Totals calculate karein (View mein kaam aayenge)
    $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

    // 4. Dynamic Delivery Fee Logic
    $firstItem = reset($cart); 
    $areaId = $firstItem['area_id'] ?? null;
    
    // dd($firstItem['area_id']);
    $deliveryFee = 0;
    $areaName = "Not Selected";

    if ($areaId) {
        $resArea = \App\Models\RestaurantArea::with('area')
                    ->where('restaurant_id', $restaurant->id)
                    ->where('area_id', $areaId)
                    ->first();

        if ($resArea) {
            $deliveryFee = $resArea->delivery_fee;
            $areaName = $resArea->area?->name ?? 'Unknown';
        }
    }

    $grandTotal = $subtotal + $deliveryFee;
    $branches = \App\Models\Branch::where('restaurant_id', $restaurant->id)
        ->get(['id', 'name', 'location', 'area_id', 'opening_time', 'closing_time', 'extra_delivery_fee', 'is_closed', 'close_reason']);
    $areas = \App\Models\Area::with(['city:id,name', 'restaurantArea'])
        ->where('restaurant_id', $restaurant->id)
        ->orderBy('name')
        ->get();

    return view('restourent.website.checkout', compact(
        'restaurant',
        'branches',
        'areas',
        'cart',
        'deliveryFee',
        'areaName',
        'areaId',
        'subtotal',
        'grandTotal'
    ));
}
private function syncAbandonedCart($restaurant_id, $cart)
{
    \Log::info("Sync start check:", ['res' => $restaurant_id, 'cart' => $cart]);
    // Agar data missing hai toh yahin se wapas chale jayein
    if (!$restaurant_id || empty($cart)) {
        \Log::warning("Abandoned Cart: Missing Res ID or Cart Data", ['res_id' => $restaurant_id]);
        return;
    }

    try {
        $userId = auth()->id();
        $sessionId = session()->getId();

        // 1. Check karein ke data table tak pohnch raha hai ya nahi
        $data = [
            'restaurant_id' => $restaurant_id,
            'user_id' => $userId,
            'session_id' => $userId ? null : $sessionId,
            'cart_data' => $cart,
            'updated_at' => now()
        ];

        // 2. Manual Update ya Create (updateOrCreate baaz dafa silenty fail hota hai)
        $record = \App\Models\AbandonedCart::where('restaurant_id', $restaurant_id)
                    ->where(function($q) use ($userId, $sessionId) {
                        if ($userId) { $q->where('user_id', $userId); }
                        else { $q->where('session_id', $sessionId); }
                    })->first();

        if ($record) {
            $record->update(['cart_data' => $cart, 'updated_at' => now()]);
            \Log::info("Abandoned Cart Updated for Res: " . $restaurant_id);
        } else {
            \App\Models\AbandonedCart::create($data);
            \Log::info("Abandoned Cart Created for Res: " . $restaurant_id);
        }

    } catch (\Exception $e) {
        // Asli wajah yahan pakri jayegi (Laravel Log mein dekhein)
        \Log::error("CRITICAL ERROR in Abandoned Cart: " . $e->getMessage());
    }
}
public function setOrderType(Request $request) {
    session(['order_type' => $request->type]); // 'delivery' ya 'pickup' save ho jayega
    return response()->json(['status' => 'success']);
}
}