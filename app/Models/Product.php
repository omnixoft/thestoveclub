<?php

namespace App\Models;

use App\Support\WebsiteCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $casts = [
        'variants' => 'array',
        'options' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function addons()
    {
        return $this->hasMany(ProductAddon::class, 'product_id');
    }

    public function scopeAvailableForSale($query)
    {
        return $query->where('is_available', 1)
            ->whereHas('category', fn ($q) => $q->where('status', 1))
            // Hidden only when every branch has run out of it.
            ->where(fn ($q) => $q->whereDoesntHave('soldOutBranches')
                ->orWhereExists(fn ($branch) => $branch->from('branches')
                    ->whereColumn('branches.restaurant_id', 'products.restaurant_id')
                    ->whereNull('branches.deleted_at')
                    ->whereNotExists(fn ($out) => $out->from('branch_sold_out')
                        ->whereColumn('branch_sold_out.branch_id', 'branches.id')
                        ->whereColumn('branch_sold_out.product_id', 'products.id'))));
    }

    public function scopeInMenuOrder($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function soldOutBranches()
    {
        return $this->belongsToMany(Branch::class, 'branch_sold_out');
    }

    public function isSoldOutAt(?int $branchId): bool
    {
        return $branchId && $this->soldOutBranches->contains('id', $branchId);
    }

    /** Staff of one branch switch a dish for their branch only; the owner switches it everywhere. */
    public function setAvailable(bool $available, ?int $branchId): void
    {
        if ($branchId) {
            $available ? $this->soldOutBranches()->detach($branchId) : $this->soldOutBranches()->syncWithoutDetaching([$branchId]);
        } else {
            $this->is_available = $available;
            $this->save();
        }
        $this->unsetRelation('soldOutBranches');
        WebsiteCache::clearHomepage($this->restaurant_id);
    }

    /** Sizes for the apps. The admin form saves prices as text ("1100"), but the apps need numbers. */
    public function sizes(): array
    {
        return collect($this->variants)->map(fn ($v) => [
            'name' => (string) ($v['name'] ?? ''),
            'price' => (float) ($v['price'] ?? 0),
        ])->values()->all();
    }

    /** Smallest price a customer can pay for this dish. */
    public function startingPrice(): float
    {
        return (float) (collect($this->variants)->min(fn ($v) => (float) ($v['price'] ?? 0)) ?? $this->price);
    }
}
