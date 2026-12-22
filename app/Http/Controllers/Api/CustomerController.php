<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\DeviceToken;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function addresses(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->addresses()
                ->orderByDesc('is_default')
                ->latest()
                ->get(),
        ]);
    }

    public function storeAddress(Request $request): JsonResponse
    {
        $data = $this->validateAddress($request);
        $user = $request->user();

        if (! empty($data['is_default']) || $user->addresses()->count() === 0) {
            $user->addresses()->update(['is_default' => false]);
            $data['is_default'] = true;
        }

        $address = $user->addresses()->create($data);

        return response()->json(['success' => true, 'data' => $address], 201);
    }

    public function updateAddress(Request $request, CustomerAddress $address): JsonResponse
    {
        abort_unless($address->user_id === $request->user()->id, 404);

        $data = $this->validateAddress($request, partial: true);

        if (! empty($data['is_default'])) {
            $request->user()->addresses()->whereKeyNot($address->id)
                ->update(['is_default' => false]);
        }

        $address->fill($data)->save();

        return response()->json(['success' => true, 'data' => $address->fresh()]);
    }

    public function deleteAddress(Request $request, CustomerAddress $address): JsonResponse
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $address->delete();

        return response()->json(['success' => true, 'message' => 'Address deleted']);
    }

    /** Orders belonging to the signed-in customer (by account or phone). */
    public function myOrders(Request $request): JsonResponse
    {
        $user = $request->user();

        $orders = Order::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->phone) {
                    $q->orWhere('delivery_phone', $user->phone);
                }
            })
            ->latest()
            ->limit(40)
            ->get([
                'unique_order_id', 'order_status', 'payment_status', 'order_type',
                'subtotal', 'delivery_charges', 'total_amount',
                'delivery_name', 'delivery_phone', 'full_address', 'created_at',
            ]);

        return response()->json([
            'success' => true,
            'data' => $orders->map(fn ($order) => [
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
            ])->values(),
        ]);
    }

    /** Register/refresh an FCM token so order-status pushes can be sent later. */
    public function storeDeviceToken(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:512'],
            'platform' => ['nullable', 'string', 'in:android,ios,web'],
        ]);

        $record = DeviceToken::updateOrCreate(
            ['token' => $data['token']],
            [
                'user_id' => $request->user()?->id,
                'platform' => $data['platform'] ?? 'android',
            ]
        );

        return response()->json(['success' => true, 'data' => ['id' => $record->id]]);
    }

    public function deleteDeviceToken(Request $request): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'max:512']]);

        DeviceToken::where('token', $data['token'])
            ->when($request->user(), fn ($q) => $q->where('user_id', $request->user()->id))
            ->delete();

        return response()->json(['success' => true, 'message' => 'Device token removed']);
    }

    private function validateAddress(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'label' => ['sometimes', 'string', 'max:60'],
            'name' => [$required, 'string', 'max:120'],
            'phone' => [$required, 'string', 'max:30'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'area_id' => ['nullable', 'integer', 'exists:areas,id'],
            'address' => [$required, 'string', 'max:1000'],
            'is_default' => ['sometimes', 'boolean'],
        ]);
    }
}
