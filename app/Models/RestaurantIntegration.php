<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantIntegration extends Model
{
    protected $fillable = ['restaurant_id', 'stripe_key', 'stripe_secret', 'fb_pixel_id'];

    // Secret key ko encrypt karne ke liye (Security)
    protected $casts = [
        'stripe_secret' => 'encrypted',
    ];
}
