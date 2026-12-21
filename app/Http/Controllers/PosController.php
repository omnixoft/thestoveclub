<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Order; // You'll need an Order model
use App\Models\OrderItem; // And an OrderItem model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    /**
     * Display the POS interface.
     */


public function index() {
    $categories = Category::where('restaurant_id', auth()->user()->restaurant_id)
        ->available()
        ->get();
    return view('restourent.order.pos', compact('categories'));
}

public function getProductsData(Request $request) {
    $products = Product::where('restaurant_id', auth()->user()->restaurant_id)
                       ->availableForSale();

    return DataTables::of($products)
        ->filter(function ($query) use ($request) {
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            if ($request->filled('subcategory_id')) {
                $query->where('subcategory_id', $request->subcategory_id);
            }
            if ($request->filled('search')) {
                $query->where('name', 'like', "%{$request->search}%");
            }
        })
        ->make(true);
}
    /**
     * Store the POS order.
     */
 public function store(Request $request)
{
    // Validate cart
    $request->validate([
        'cart' => 'required|array|min:1',
    ]);

    try {
        DB::beginTransaction();

        $order = new Order();
        $order->restaurant_id = auth()->user()->restaurant_id;
        // Migration fields ke mutabiq values:
        $order->unique_order_id = 'ORD-' . strtoupper(uniqid());
        $order->order_type      = 'takeaway'; // POS orders usually takeaway
        $order->order_source    = 'offline';  // POS is offline source
        $order->payment_method  = 'Cash';      // Ya $request->payment_method
        $order->payment_status  = 'paid';     // POS par payment foran hoti hai
        $order->order_status    = 'delivered'; // Migration mein 'delivered' hai, 'completed' nahi

        // Amounts (Decimal format)
        $total = collect($request->cart)->sum(function($item) {
            return $item['price'] * $item['qty'];
        });

        $order->subtotal     = $total;
        $order->total_amount = $total;
        $order->tax          = 0; 
        $order->discount     = 0;
        $order->delivery_charges = 0;

        $order->save();

        // Save Order Items
        foreach ($request->cart as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_name' => $item['name'],
                'price'        => $item['price'],
                'quantity'     => $item['qty'],
                'subtotal'     => $item['price'] * $item['qty'],
            ]);
        }

        DB::commit();

        return response()->json([
            'status'   => 'success',
            'message'  => 'POS Order processed successfully!',
            'order_id' => $order->id
        ]);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json([
            'status'  => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}


        public function getSubcategories($category_id)
{
    // Sirf us category ki subcategories fetch karein
    $subcategories = \App\Models\Subcategory::where('category_id', $category_id)
                                            ->where('status', 1)
                                            ->get(['id', 'name']);

    return response()->json($subcategories);
}


public function getProducts(Request $request)
{
    $query = Product::with('addons:id,product_id,name,price')
                    ->where('restaurant_id', auth()->user()->restaurant_id)
                    ->availableForSale();

    // Filtering Logic
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }
    if ($request->filled('subcategory_id')) {
        $query->where('subcategory_id', $request->subcategory_id);
    }
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $products = $query->get();

    return response()->json($products);
}
}