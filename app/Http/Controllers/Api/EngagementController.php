<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AbandonedCart;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EngagementController extends Controller
{
    /** Visible customer reviews, newest first. */
    public function reviews(): JsonResponse
    {
        $reviews = Review::where('is_visible', true)
            ->latest()
            ->limit(50)
            ->get(['id', 'customer_name', 'rating', 'comment', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => [
                'average_rating' => round((float) Review::where('is_visible', true)->avg('rating'), 1),
                'total' => Review::where('is_visible', true)->count(),
                'reviews' => $reviews->map(fn ($r) => [
                    'id' => $r->id,
                    'customer_name' => $r->customer_name,
                    'rating' => (int) $r->rating,
                    'comment' => $r->comment,
                    'created_at' => optional($r->created_at)?->timezone('Asia/Karachi')->format('d M Y'),
                ])->values(),
            ],
        ]);
    }

    /**
     * Leave a review for a delivered order. The phone must match the order,
     * so reviews cannot be posted against somebody else's order.
     */
    public function storeReview(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:30'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = Order::where('unique_order_id', $data['order_id'])->first();

        if (! $order || $this->normalizePhone($order->delivery_phone) !== $this->normalizePhone($data['phone'])) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        if (! in_array($order->order_status, ['delivered', 'served'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'You can review an order after it is delivered.',
            ], 422);
        }

        $review = Review::updateOrCreate(
            ['order_id' => $order->id],
            [
                'customer_name' => $order->delivery_name,
                'customer_phone' => $order->delivery_phone,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'is_visible' => true,
            ]
        );

        return response()->json(['success' => true, 'data' => ['id' => $review->id]], 201);
    }

    /** Sync the app cart so the admin abandoned-carts panel can see it. */
    public function syncAbandonedCart(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['required', 'string', 'max:120'],
            'cart' => ['present', 'array'],
        ]);

        $restaurant = Restaurant::where('status', 'active')->orderBy('created_at')->first();

        if (empty($data['cart'])) {
            AbandonedCart::where('session_id', $data['session_id'])->delete();

            return response()->json(['success' => true, 'message' => 'Cart cleared']);
        }

        $record = AbandonedCart::updateOrCreate(
            ['session_id' => $data['session_id']],
            [
                'restaurant_id' => $restaurant?->id,
                'user_id' => $request->user()?->id,
                'cart_data' => $data['cart'],
            ]
        );

        return response()->json(['success' => true, 'data' => ['id' => $record->id]]);
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (str_starts_with($digits, '92')) {
            $digits = '0'.substr($digits, 2);
        }

        return $digits;
    }
}
