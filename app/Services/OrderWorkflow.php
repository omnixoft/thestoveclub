<?php

namespace App\Services;

use App\Http\Controllers\Api\Concerns\InteractsWithStaff;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductRecipe;
use App\Models\StaffAttendance;
use App\Models\StockMovement;
use App\Models\Table;
use App\Models\User;
use App\Support\StripeGateway;
use Illuminate\Support\Facades\DB;

/** What may happen to an order, and everything that follows from it. Used by the web panel, counter and staff app. */
class OrderWorkflow
{
    use InteractsWithStaff;

    /** Allowed order-status transitions per role: from => [to, ...] */
    private const TRANSITIONS = [
        'branch-kitchen' => [
            'accepted' => ['preparing'],
            'preparing' => ['ready'],
        ],
        'rider' => [
            'dispatched' => ['delivered'],
        ],
        'waiter' => [
            'ready' => ['served'],
        ],
        'branch-cashier' => [
            'pending' => ['accepted', 'cancelled'],
            'ready' => ['dispatched', 'delivered'],
        ],
    ];

    private const FLOW = ['pending', 'accepted', 'preparing', 'ready', 'dispatched', 'delivered'];

    public function canMove(User $user, string $from, string $to): bool
    {
        if ($user->hasAnyRole(self::MANAGER_ROLES, 'web')) {
            if ($to === 'cancelled') {
                return ! in_array($from, [...Order::FINISHED, 'cancelled'], true);
            }
            if ($to === 'served') {
                return $from === 'ready';
            }
            $fromIndex = array_search($from, self::FLOW, true);
            $toIndex = array_search($to, self::FLOW, true);

            return $fromIndex !== false && $toIndex !== false && $toIndex > $fromIndex;
        }

        foreach (self::TRANSITIONS as $role => $map) {
            if ($user->hasRole($role, 'web') && in_array($to, $map[$from] ?? [], true)) {
                return true;
            }
        }

        return false;
    }

    /** Next statuses to offer on screen for this order. */
    public function nextStatuses(User $user, Order $order): array
    {
        $fits = fn (string $status) => match ($status) {
            'dispatched' => $order->order_type === 'delivery' && $order->rider_id,
            'served' => $order->order_type === 'dine_in',
            default => true,
        };

        return array_values(array_filter(
            [...self::FLOW, 'served', 'cancelled'],
            fn ($status) => $this->canMove($user, $order->order_status, $status) && $fits($status)
        ));
    }

    public function move(Order $order, string $to, User $user, ?string $note = null): void
    {
        abort_if(
            $to === 'dispatched' && $order->order_type === 'delivery' && ! $order->rider_id,
            422, 'Choose a rider before sending this order out.'
        );
        if ($to === 'cancelled' && $order->payment_status === 'paid') {
            $this->refund($order, $user, $note ?: 'Order cancelled');

            return;
        }

        DB::transaction(function () use ($order, $to, $user, $note) {
            $from = $this->lock($order);
            $order->order_status = $to;

            if ($to === 'delivered') {
                $order->order_delivery_time = now();
                $order->payment_status = 'paid';
                Payment::where('order_id', $order->id)->update(['status' => 'success']);
            }
            if ($to === 'cancelled') {
                Payment::where('order_id', $order->id)->update(['status' => 'failed']);
            }

            $order->save();
            $this->recordHistory($order, $from, $to, $user, $note);
            $this->syncStock($order, $user);
            $this->syncTable($order->table_id);
        });

        $this->notifyStatus($order, $to);
    }

    /** Gives the whole amount back and closes the order. Card payments are refunded through Stripe. */
    public function refund(Order $order, User $user, string $reason): void
    {
        DB::transaction(function () use ($order, $user, $reason) {
            $from = $this->lock($order);
            abort_if($order->payment_status !== 'paid', 422, 'Only a paid order can be refunded.');

            $payment = Payment::where('order_id', $order->id)->latest('id')->first();
            $order->forceFill(['order_status' => 'cancelled', 'payment_status' => 'refunded'])->save();
            $payment?->update(['status' => 'refunded']);
            $amount = number_format((float) $order->total_amount);
            $this->recordHistory($order, $from, 'cancelled', $user, str("Refunded Rs. {$amount}: {$reason}")->limit(250, ''));
            if (! in_array($from, Order::FINISHED, true)) {
                $this->syncStock($order, $user);
            }
            $this->syncTable($order->table_id);

            // Last, so a refusal from Stripe leaves the order unchanged.
            if ($payment?->transaction_id) {
                StripeGateway::for($order->restaurant_id)->refund($payment->transaction_id);
            }
        });

        $this->notifyStatus($order, 'cancelled');
    }

    public function collectPayment(Order $order, User $user, string $method, ?float $received): void
    {
        DB::transaction(function () use ($order, $user, $method, $received) {
            $this->lock($order);
            abort_if($order->order_status === 'cancelled', 422, 'This order was cancelled, so no payment can be taken.');
            abort_if($order->payment_status === 'paid', 422, 'This order is already paid.');
            $total = (float) $order->total_amount;
            abort_if($received !== null && $received < $total, 422, 'The full bill of Rs. '.number_format($total).' has to be collected.');

            $order->forceFill([
                'payment_status' => 'paid',
                'payment_method' => $method === 'cash' ? 'Cash' : $method,
                'cashier_id' => $order->cashier_id ?? $user->id,
            ])->save();
            Payment::updateOrCreate(['order_id' => $order->id], [
                'restaurant_id' => $order->restaurant_id,
                'branch_id' => $order->branch_id,
                'amount' => $total,
                'method' => $method,
                'status' => 'success',
            ]);
            $this->syncTable($order->table_id);
        });
    }

    public function assignRider(Order $order, int $riderId, User $user): void
    {
        abort_if($order->order_type !== 'delivery', 422, 'Only delivery orders need a rider.');
        abort_if(in_array($order->order_status, [...Order::FINISHED, 'cancelled'], true), 422, 'This order is already closed.');

        $rider = User::withRole('rider')->where('restaurant_id', $order->restaurant_id)->find($riderId);
        abort_if(
            ! $rider || ($rider->branch_id && $order->branch_id && $rider->branch_id !== $order->branch_id),
            422, 'Rider not found in your branch'
        );

        // Branches that use attendance may only pick a rider who is at work and free.
        if (StaffAttendance::onDuty()->where('branch_id', $order->branch_id)->exists()) {
            abort_if(! StaffAttendance::onDuty()->where('user_id', $rider->id)->exists(), 422, 'Selected rider is not checked in today');
            abort_if(
                Order::where('rider_id', $rider->id)->where('order_status', 'dispatched')->where('id', '!=', $order->id)->exists(),
                422, 'Selected rider is already on an active delivery'
            );
        }

        $order->forceFill(['rider_id' => $rider->id, 'rider_name' => $rider->name])->save();
        if ($order->order_status === 'ready') {
            $this->move($order, 'dispatched', $user, 'Rider assigned');
        }

        $this->notifyUser(
            $rider->id, 'order_assigned', 'New Delivery Assigned',
            "Order {$order->unique_order_id} has been assigned to you.", $this->payload($order)
        );
    }

    public function announceNewOrder(Order $order): void
    {
        $this->notifyBranchRoles(
            $order->restaurant_id, $order->branch_id, ['branch-cashier', 'branch', 'Restaurant'],
            'new_order', 'New order',
            "{$order->delivery_name}, Rs. ".number_format((float) $order->total_amount)." ({$order->unique_order_id}).",
            $this->payload($order)
        );
    }

    /** A table is occupied while it has an order that is unfinished or not paid yet. */
    public function syncTable(?int $tableId): void
    {
        if (! $tableId) {
            return;
        }
        $busy = Order::where('table_id', $tableId)
            ->where('created_at', '>=', now()->subDay())
            ->where(fn ($q) => $q->unfinished()->orWhere(fn ($unpaid) => $unpaid->awaitingPayment()))
            ->exists();

        Table::whereKey($tableId)->update($busy ? ['status' => 'occupied'] : [
            'status' => 'available', 'waiter_id' => null, 'customer_name' => null, 'customer_phone' => null,
        ]);
    }

    /** Takes recipe ingredients out of stock once the food is made; puts them back if the order is cancelled. */
    public function syncStock(Order $order, ?User $user): void
    {
        $taken = StockMovement::where('order_id', $order->id)->where('type', 'order_deduction')->get();

        if ($order->order_status === 'cancelled') {
            if (StockMovement::where('order_id', $order->id)->where('type', 'order_return')->exists()) {
                return;
            }
            foreach ($taken as $movement) {
                InventoryItem::whereKey($movement->inventory_item_id)->increment('current_quantity', -$movement->quantity);
                StockMovement::create([
                    ...$movement->only(['inventory_item_id', 'branch_id', 'unit_cost', 'total_cost', 'order_id']),
                    'type' => 'order_return',
                    'quantity' => -$movement->quantity,
                    'note' => "Order {$order->unique_order_id} cancelled",
                    'created_by' => $user?->id,
                ]);
            }

            return;
        }

        if ($taken->isNotEmpty() || ! in_array($order->order_status, ['ready', 'dispatched', ...Order::FINISHED], true)) {
            return;
        }

        foreach ($order->items()->get() as $line) {
            $size = json_decode((string) $line->variant, true)['name'] ?? $line->variant;
            $recipes = ProductRecipe::where('product_id', $line->product_id)
                ->where(fn ($q) => $q->whereNull('variant_name')->when($size, fn ($q) => $q->orWhere('variant_name', $size)))
                ->get();

            foreach ($recipes as $recipe) {
                $item = InventoryItem::whereKey($recipe->inventory_item_id)
                    ->where(fn ($q) => $q->where('branch_id', $order->branch_id)->orWhereNull('branch_id'))
                    ->lockForUpdate()->first();
                $quantity = $item ? min($item->current_quantity, round($recipe->quantity * $line->quantity, 3)) : 0;
                if ($quantity <= 0) {
                    continue;
                }

                $item->current_quantity -= $quantity;
                $item->save();
                StockMovement::create([
                    'inventory_item_id' => $item->id,
                    'branch_id' => $order->branch_id,
                    'type' => 'order_deduction',
                    'quantity' => -$quantity,
                    'unit_cost' => $item->average_cost_per_unit,
                    'total_cost' => round($quantity * $item->average_cost_per_unit, 2),
                    'order_id' => $order->id,
                    'note' => "Order {$order->unique_order_id}",
                    'created_by' => $user?->id,
                ]);
                $this->warnIfLow($item);
            }
        }
    }

    public function warnIfLow(InventoryItem $item): void
    {
        if (! $item->isLowStock()) {
            return;
        }
        $this->notifyBranchRoles(
            $item->restaurant_id, $item->branch_id, ['branch', 'Restaurant', 'branch-kitchen'],
            'low_stock', 'Low Stock Alert',
            "{$item->name} is low ({$item->current_quantity} / {$item->minimum_quantity} {$item->unit}).",
            ['inventory_item_id' => $item->id]
        );
    }

    public function recordHistory(Order $order, ?string $from, string $to, ?User $user, ?string $note): void
    {
        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'changed_by' => $user?->id,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /** Locks the order row, and stops if somebody else changed it since it was read. */
    private function lock(Order $order): string
    {
        $current = Order::lockForUpdate()->find($order->id);
        abort_if(
            ! $current || $current->order_status !== $order->order_status || $current->payment_status !== $order->payment_status,
            409, 'This order was just changed by someone else. Refresh and try again.'
        );

        return $current->order_status;
    }

    private function payload(Order $order): array
    {
        return ['order_id' => $order->id, 'unique_order_id' => $order->unique_order_id, 'status' => $order->order_status];
    }

    private function notifyStatus(Order $order, string $status): void
    {
        $id = $order->unique_order_id;
        $tell = fn (array $roles, string $type, string $title, string $body) => $this->notifyBranchRoles(
            $order->restaurant_id, $order->branch_id, $roles, $type, $title, $body, $this->payload($order)
        );

        if ($status === 'accepted') {
            $tell(['branch-kitchen'], 'new_order', 'New Kitchen Order', "Order $id is ready to prepare.");
        } elseif ($status === 'ready' && $order->order_type === 'dine_in' && $order->waiter_id) {
            $this->notifyUser($order->waiter_id, 'order_ready', 'Dine-in Order Ready', "Order $id is ready to serve.", $this->payload($order));
        } elseif ($status === 'ready' && $order->order_type === 'dine_in') {
            $tell(['waiter'], 'order_ready', 'Dine-in Order Ready', "Order $id is ready to serve.");
        } elseif ($status === 'ready') {
            $tell(['branch', 'branch-cashier'], 'order_ready', 'Order Ready', "Order $id is ready for dispatch/pickup.");
        } elseif ($status === 'cancelled') {
            $tell(['branch-kitchen', 'branch-cashier'], 'order_cancelled', 'Order Cancelled', "Order $id was cancelled.");
        }
    }
}
