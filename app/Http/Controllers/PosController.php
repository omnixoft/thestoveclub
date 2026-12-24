<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\RestaurantArea;
use Illuminate\Http\Request;

class PosController extends Controller
{
    /**
     * Display the POS interface.
     */
    public function index()
    {
        $restaurantId = auth()->user()->restaurant_id;

        return view('restourent.order.pos', [
            'categories' => Category::when($restaurantId, fn ($q) => $q->where('restaurant_id', $restaurantId))->available()->orderBy('sort_order')->get(),
            'branches' => $this->branchChoices(),
            'areas' => RestaurantArea::with('area')->when($restaurantId, fn ($q) => $q->where('restaurant_id', $restaurantId))->get()->sortBy('area.name'),
        ]);
    }

    /**
     * Products for the POS grid, filtered by category or search.
     */
    public function getProducts(Request $request)
    {
        $query = Product::with('addons:id,product_id,name,price')
            ->when(auth()->user()->restaurant_id, fn ($q, $id) => $q->where('restaurant_id', $id))
            ->availableForSale()
            ->when(auth()->user()->branch_id ?? $request->branch_id, fn ($q, $id) => $q
                ->whereDoesntHave('soldOutBranches', fn ($b) => $b->where('branches.id', $id)));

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

        $products = $query->inMenuOrder()->get();

        return response()->json($products);
    }
}
