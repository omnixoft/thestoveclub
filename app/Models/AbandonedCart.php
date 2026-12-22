<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbandonedCart extends Model
{
    // Fillable lazmi check karein
    protected $table = 'abandoned_carts'; // Manual table name

    protected $fillable = ['restaurant_id', 'session_id', 'user_id', 'cart_data'];

    protected $casts = ['cart_data' => 'array'];

    // Agar user relationship check karni ho
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
