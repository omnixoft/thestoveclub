<?php

namespace App\Http\Controllers;

use App\Models\AbandonedCart;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function toggleVisibility($id)
    {
        $review = $this->ownReviews()->findOrFail($id);
        $review->is_visible = ! $review->is_visible;
        $review->save();

        return response()->json(['status' => 'success', 'message' => 'Review visibility updated!']);
    }

    public function destroy($id)
    {
        $this->ownReviews()->findOrFail($id)->delete();

        return back()->with('success', 'Review deleted successfully!');
    }

    public function index()
    {
        // Review -> Order -> Items (Nested Eager Loading)
        $reviews = $this->ownReviews()->with(['order.items'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('restourent.reviews.index', compact('reviews'));
    }

    public function topProducts()
    {
        // Top 5 Products based on total quantity sold
        $topProducts = OrderItem::whereHas('order', function ($query) {
            $query->where('order_status', 'delivered')->visibleTo(auth()->user());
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
        $user = auth()->user();
        $abandonedCarts = AbandonedCart::when(! $user->hasRole('super-admin'), fn ($q) => $q->where('restaurant_id', $user->restaurant_id))
            ->latest()
            ->get();

        return view('restourent.reviews.abandoned_carts', compact('abandonedCarts'));
    }

    private function ownReviews()
    {
        return Review::whereHas('order', fn ($q) => $q->visibleTo(auth()->user()));
    }
}
