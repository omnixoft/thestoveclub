<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Product;

/** Prices a cart from the database. Prices sent by a browser or app are never used. */
class OrderPricing
{
    /**
     * Stops with a 422 message when something in the cart cannot be sold.
     *
     * @return array{0: list<array<string, mixed>>, 1: float} priced items and their subtotal
     */
    public function price(array $items, string $restaurantId, Branch $branch): array
    {
        abort_if($items === [], 422, 'Your cart is empty.');

        $subtotal = 0.0;
        $priced = [];

        foreach ($items as $item) {
            abort_if(! is_array($item) || empty($item['product_id']), 422, 'Invalid item in cart.');

            $qty = (int) ($item['qty'] ?? $item['quantity'] ?? 0);
            abort_if($qty < 1 || $qty > 50, 422, 'You can order 1 to 50 of each dish.');

            $product = Product::with('addons')->where('restaurant_id', $restaurantId)
                ->availableForSale()->find($item['product_id']);
            abort_if(! $product, 422, 'One of the dishes is no longer available. Please remove it and try again.');
            abort_if($product->isSoldOutAt($branch->id), 422, "{$product->name} is sold out at {$branch->name}.");

            $price = (float) $product->price;

            $variant = $this->decode($item['variant'] ?? null);
            $variantName = is_array($variant) ? ($variant['name'] ?? null) : $variant;
            $item['variant'] = null;
            if ($variantName) {
                $match = collect($product->variants)->firstWhere('name', $variantName);
                abort_if(! $match, 422, "Selected size is not available for {$product->name}.");
                $price = (float) ($match['price'] ?? 0);
                $item['variant'] = json_encode(['name' => $match['name'], 'price' => $price]);
            }
            abort_if($price <= 0, 422, "{$product->name} has no price yet. Please call the restaurant.");

            $addons = [];
            foreach ((array) $this->decode($item['addons'] ?? []) as $addon) {
                $match = $product->addons->firstWhere('id', (int) (is_array($addon) ? ($addon['id'] ?? 0) : $addon));
                abort_if(! $match || $match->price < 0, 422, "Selected add-on is not available for {$product->name}.");
                $price += (float) $match->price;
                $addons[] = ['id' => $match->id, 'name' => $match->name, 'price' => (float) $match->price];
            }

            $option = $this->decode($item['option'] ?? null) ?: null;
            abort_if($option && ! in_array($option, (array) $product->options, true), 422, "Selected option is not available for {$product->name}.");
            $price = round($price, 2);
            $subtotal += $price * $qty;
            $priced[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $price,
                'qty' => $qty,
                'variant' => $item['variant'],
                'option' => $option,
                'addons' => json_encode($addons),
                'instructions' => str((string) ($item['instructions'] ?? ''))->limit(300, '')->toString() ?: null,
            ];
        }

        return [$priced, round($subtotal, 2)];
    }

    /** Accepts JSON text, a plain name or an array. */
    private function decode(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        return json_decode($value, true) ?? (in_array($value, ['', 'null'], true) ? null : $value);
    }
}
