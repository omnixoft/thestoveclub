<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem; // You'll need an Order model
use App\Models\Product; // And an OrderItem model
use Illuminate\Http\Request;

class PosController extends Controller
{
    /**
     * Display the POS interface.
     */
    public function index()
    {
        $categories = Category::where('restaurant_id', auth()->user()->restaurant_id)
            ->available()
            ->get();

        return view('restourent.order.pos', compact('categories'));
    }

    /**
     * Store the POS order.
     */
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
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        $products = $query->get();

        return response()->json($products);
    }
}
