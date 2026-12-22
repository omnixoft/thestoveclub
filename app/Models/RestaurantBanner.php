<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBanner extends Model
{
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
