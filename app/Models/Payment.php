<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // Yeh line add karein ya update karein
    protected $fillable = [
        'order_id',
        'restaurant_id',
        'branch_id',
        'amount',
        'method',
        'transaction_id',
        'status',
    ];
}
