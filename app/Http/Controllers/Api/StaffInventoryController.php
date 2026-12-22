<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\InteractsWithStaff;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\InventoryItem;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffInventoryController extends Controller
{
    use InteractsWithStaff;

    public function items(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-kitchen']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $items = $this->scopeBranchQuery(InventoryItem::query(), $user)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->query('category')))
            ->orderBy('name')
            ->get();

        return $this->ok($items->map(fn (InventoryItem $i) => $this->formatItem($i))->values());
    }

    public function storeItem(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:meat,dairy,dry,packaging,beverage,other'],
            'unit' => ['required', 'in:kg,g,litre,ml,piece'],
            'current_quantity' => ['nullable', 'numeric', 'min:0'],
            'minimum_quantity' => ['required', 'numeric', 'min:0'],
            'average_cost_per_unit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $restaurantId = $user->restaurant_id ?? Branch::find($user->branch_id)?->restaurant_id;
        if (!$restaurantId) {
            return $this->fail('Your account is not linked to a restaurant', 422);
        }

        $item = DB::transaction(function () use ($data, $user, $restaurantId) {
            $initialQty = (float) ($data['current_quantity'] ?? 0);
            $unitCost = (float) ($data['average_cost_per_unit'] ?? 0);

            $item = InventoryItem::create([
                'restaurant_id' => $restaurantId,
                'branch_id' => $user->branch_id,
                'name' => $data['name'],
                'category' => $data['category'],
                'unit' => $data['unit'],
                'current_quantity' => $initialQty,
                'minimum_quantity' => (float) $data['minimum_quantity'],
                'average_cost_per_unit' => $unitCost,
                'is_active' => true,
            ]);

            if ($initialQty > 0) {
                StockMovement::create([
                    'inventory_item_id' => $item->id,
                    'branch_id' => $user->branch_id,
                    'type' => 'purchase',
                    'quantity' => $initialQty,
                    'unit_cost' => $unitCost,
                    'total_cost' => round($initialQty * $unitCost, 2),
                    'note' => 'Opening stock',
                    'created_by' => $user->id,
                ]);
            }

            return $item;
        });

        return $this->ok($this->formatItem($item), 201);
    }

    public function movements(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-kitchen']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $itemIds = $this->scopeBranchQuery(InventoryItem::query(), $user)->pluck('id');
        $movements = StockMovement::with(['item:id,name,unit', 'creator:id,name'])
            ->whereIn('inventory_item_id', $itemIds)
            ->when($request->filled('inventory_item_id'), fn ($q) => $q->where('inventory_item_id', $request->query('inventory_item_id')))
            ->latest()
            ->limit(100)
            ->get();

        return $this->ok($movements->map(fn (StockMovement $m) => [
            'id' => $m->id,
            'inventory_item_id' => $m->inventory_item_id,
            'item_name' => $m->item?->name,
            'unit' => $m->item?->unit,
            'type' => $m->type,
            'quantity' => (float) $m->quantity,
            'unit_cost' => $m->unit_cost !== null ? (float) $m->unit_cost : null,
            'total_cost' => $m->total_cost !== null ? (float) $m->total_cost : null,
            'order_id' => $m->order_id,
            'supplier_name' => $m->supplier_name,
            'note' => $m->note,
            'created_by_name' => $m->creator?->name,
            'created_at' => $m->created_at?->toIso8601String(),
        ])->values());
    }

    public function storeMovement(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-kitchen']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $allowedTypes = $user->hasAnyRole(self::MANAGER_ROLES, 'web')
            ? ['purchase', 'wastage', 'adjustment', 'transfer_in', 'transfer_out']
            : ['wastage'];

        $data = $request->validate([
            'inventory_item_id' => ['required', 'integer', 'exists:inventory_items,id'],
            'type' => ['required', 'in:' . implode(',', $allowedTypes)],
            'quantity' => ['required', 'numeric', 'not_in:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier_name' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $item = $this->scopeBranchQuery(InventoryItem::query(), $user)->find($data['inventory_item_id']);
        if (!$item) {
            return $this->fail('Inventory item not found', 404);
        }

        $movement = DB::transaction(function () use ($item, $data, $user) {
            $rawQty = abs((float) $data['quantity']);
            $signedQty = match ($data['type']) {
                'wastage', 'transfer_out' => -$rawQty,
                'adjustment' => (float) $data['quantity'],
                default => $rawQty,
            };

            $unitCost = isset($data['unit_cost']) ? (float) $data['unit_cost'] : (float) $item->average_cost_per_unit;
            $newQty = max(0, (float) $item->current_quantity + $signedQty);

            if ($data['type'] === 'purchase' && $rawQty > 0 && isset($data['unit_cost'])) {
                $existingVal = max(0, (float) $item->current_quantity) * (float) $item->average_cost_per_unit;
                $newVal = $rawQty * $unitCost;
                $totalQty = max(0.001, max(0, (float) $item->current_quantity) + $rawQty);
                $item->average_cost_per_unit = round(($existingVal + $newVal) / $totalQty, 2);
            }

            $item->current_quantity = $newQty;
            $item->save();

            $movement = StockMovement::create([
                'inventory_item_id' => $item->id,
                'branch_id' => $item->branch_id,
                'type' => $data['type'],
                'quantity' => $signedQty,
                'unit_cost' => $unitCost,
                'total_cost' => round(abs($signedQty) * $unitCost, 2),
                'supplier_name' => $data['supplier_name'] ?? null,
                'note' => $data['note'] ?? null,
                'created_by' => $user->id,
            ]);

            if ($item->isLowStock()) {
                $this->notifyBranchRoles(
                    $item->restaurant_id,
                    $item->branch_id,
                    ['branch', 'Restaurant', 'branch-kitchen'],
                    'low_stock',
                    'Low Stock Alert',
                    "{$item->name} is low ({$item->current_quantity} / {$item->minimum_quantity} {$item->unit}).",
                    ['inventory_item_id' => $item->id]
                );
            }

            return $movement;
        });

        return $this->ok([
            'movement_id' => $movement->id,
            'item' => $this->formatItem($item->fresh()),
        ], 201);
    }

    public function recipes(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-kitchen']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $restaurantId = $user->restaurant_id ?? Branch::find($user->branch_id)?->restaurant_id;
        $productIds = Product::where('restaurant_id', $restaurantId)->pluck('id');

        $recipes = ProductRecipe::with(['product:id,name', 'inventoryItem:id,name,unit'])
            ->whereIn('product_id', $productIds)
            ->when($request->filled('product_id'), fn ($q) => $q->where('product_id', $request->query('product_id')))
            ->get();

        return $this->ok($recipes->map(fn (ProductRecipe $r) => [
            'id' => $r->id,
            'product_id' => $r->product_id,
            'product_name' => $r->product?->name,
            'variant_name' => $r->variant_name,
            'inventory_item_id' => $r->inventory_item_id,
            'ingredient_name' => $r->inventoryItem?->name,
            'unit' => $r->inventoryItem?->unit,
            'quantity' => (float) $r->quantity,
        ])->values());
    }

    public function storeRecipe(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_name' => ['nullable', 'string', 'max:120'],
            'inventory_item_id' => ['required', 'integer', 'exists:inventory_items,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        $recipe = ProductRecipe::updateOrCreate(
            [
                'product_id' => $data['product_id'],
                'variant_name' => $data['variant_name'] ?? null,
                'inventory_item_id' => $data['inventory_item_id'],
            ],
            ['quantity' => $data['quantity']]
        );

        return $this->ok($recipe->load(['product:id,name', 'inventoryItem:id,name,unit']), 201);
    }

    public function lowStock(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, [...self::MANAGER_ROLES, 'branch-kitchen']);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $items = $this->scopeBranchQuery(InventoryItem::query(), $user)
            ->whereColumn('current_quantity', '<=', 'minimum_quantity')
            ->orderBy('name')
            ->get();

        return $this->ok($items->map(fn (InventoryItem $i) => $this->formatItem($i))->values());
    }

    public function budget(Request $request): JsonResponse
    {
        $user = $this->staffUser($request, self::MANAGER_ROLES);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $month = $request->query('month', now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $items = $this->scopeBranchQuery(InventoryItem::query(), $user)->get();
        $itemIds = $items->pluck('id');

        $movements = StockMovement::with('item:id,category')
            ->whereIn('inventory_item_id', $itemIds)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $purchasesTotal = (float) $movements->where('type', 'purchase')->sum('total_cost');
        $wastageTotal = (float) $movements->where('type', 'wastage')->sum('total_cost');
        $usageTotal = (float) $movements->where('type', 'order_deduction')->sum('total_cost');
        $stockValue = (float) $items->sum(fn ($i) => (float) $i->current_quantity * (float) $i->average_cost_per_unit);

        $byCategory = $movements->where('type', 'purchase')
            ->groupBy(fn ($m) => $m->item?->category ?? 'other')
            ->map(fn ($group) => round((float) $group->sum('total_cost'), 2));

        return $this->ok([
            'month' => $month,
            'purchases_total' => round($purchasesTotal, 2),
            'wastage_total' => round($wastageTotal, 2),
            'order_usage_cost' => round($usageTotal, 2),
            'current_stock_value' => round($stockValue, 2),
            'low_stock_count' => $items->filter->isLowStock()->count(),
            'purchases_by_category' => $byCategory,
        ]);
    }

    private function formatItem(InventoryItem $i): array
    {
        return [
            'id' => $i->id,
            'name' => $i->name,
            'category' => $i->category,
            'unit' => $i->unit,
            'current_quantity' => (float) $i->current_quantity,
            'minimum_quantity' => (float) $i->minimum_quantity,
            'average_cost_per_unit' => (float) $i->average_cost_per_unit,
            'is_low_stock' => $i->isLowStock(),
            'is_active' => (bool) $i->is_active,
        ];
    }
}
