<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    // App\Models\Table.php
    protected $fillable = [
        'restaurant_id', 'branch_id', 'waiter_id', 'table_name',
        'seats', 'customer_name', 'customer_phone', 'note',
        'booking_type', 'booking_time', 'last_booked_at', 'status',
    ];
}
