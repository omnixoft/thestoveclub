<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = [
        'restaurant_id',
        'branch_id',
        'name',
        'category',
        'unit',
        'current_quantity',
        'minimum_quantity',
        'average_cost_per_unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'current_quantity' => 'float',
            'minimum_quantity' => 'float',
            'average_cost_per_unit' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function recipes()
    {
        return $this->hasMany(ProductRecipe::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->current_quantity <= (float) $this->minimum_quantity;
    }
}
