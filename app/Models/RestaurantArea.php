<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantArea extends Model
{
    protected $fillable = ['restaurant_id', 'area_id', 'delivery_fee', 'delivery_time'];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
