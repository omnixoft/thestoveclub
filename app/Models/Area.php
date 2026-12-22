<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function restaurantArea()
    {
        // Agar ek area ki multiple restaurants ke liye alag fees hai,
        // to yahan hasOne ya hasMany use hoga context ke mutabiq.
        return $this->hasOne(RestaurantArea::class, 'area_id');
    }
}
