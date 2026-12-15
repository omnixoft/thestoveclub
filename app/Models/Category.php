<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <--- Add this
use App\Models\Restaurant;

class Category extends Model
{
    protected $fillable = ['restaurant_id', 'name', 'slug', 'image', 'status', 'sort_order'];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeAvailable($query)
    {
        return $query->where('status', 1);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function restaurant(): BelongsTo
    {
        // Use 'restaurant_id' as the foreign key, not 'id'
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

     public function subcategory()
{
    return $this->belongsTo(Subcategory::class, 'subcategory_id');
}

}