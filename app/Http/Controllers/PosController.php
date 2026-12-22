<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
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
     * Products for the POS grid, filtered by category or search.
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
