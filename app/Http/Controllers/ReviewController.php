<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\OrderItem;
use \App\Models\AbandonedCart;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{


public function toggleVisibility($id)
{
    $review = \App\Models\Review::findOrFail($id);
    $review->is_visible = !$review->is_visible;
    $review->save();

    return response()->json(['status' => 'success', 'message' => 'Review visibility updated!']);
}

public function destroy($id)
{
    \App\Models\Review::findOrFail($id)->delete();
    return back()->with('success', 'Review deleted successfully!');
}
    public function index()
{
    // Review -> Order -> Items (Nested Eager Loading)
    $reviews = \App\Models\Review::with(['order.items'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

    return view('restourent.reviews.index', compact('reviews'));
}


public function topProducts()
{
    // Top 5 Products based on total quantity sold
 $topProducts = OrderItem::whereHas('order', function($query) {
                $query->where('order_status', 'delivered'); // Make sure column name is correct
            })
            ->select(
                'item_name_snapshot', 
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(total_price) as total_revenue')
            )
            ->groupBy('item_name_snapshot')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

    return view('restourent.reviews.topfiveproduct', compact('topProducts'));
}



public function showAbandonedCarts()
{
    // Carts ko fetch karein aur check karein ke data null na ho
    $abandonedCarts = \App\Models\AbandonedCart::
                        get();

    // Agar data bilkul nahi hai toh khali collection bhejien (taake count error na de)
    if (!$abandonedCarts) {
        $abandonedCarts = collect();
    }

    return view('restourent.reviews.abandoned_carts', compact('abandonedCarts'));
}
}
