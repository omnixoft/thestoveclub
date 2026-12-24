<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** Statuses that count as a completed sale. */
    public const FINISHED = ['delivered', 'served'];

    /** Names shown in reports for the stored payment methods. */
    public const METHOD_LABELS = ['cod' => 'Cash', 'Cash' => 'Cash', 'card' => 'Card', 'online' => 'Online', 'other' => 'Other'];

    protected $guarded = []; // Sab allowed hai

    public function scopeCompleted($query)
    {
        return $query->whereIn('order_status', self::FINISHED);
    }

    public function scopeUnfinished($query)
    {
        return $query->whereNotIn('order_status', [...self::FINISHED, 'cancelled']);
    }

    /** Food already given, money still to collect. */
    public function scopeAwaitingPayment($query)
    {
        return $query->completed()->where('payment_status', 'unpaid');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

    // App\Models\Order.php mein add karein
    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }
    // app/Models/Order.php

    public function branch()
    {
        // Agar aapke orders table mein 'branch_id' ka column hai
        return $this->belongsTo(Branch::class, 'branch_id')->withTrashed();
    }

    public function area()
    {
        // Agar orders table mein 'area_id' ka column hai
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function formattedOrderDate(): string
    {
        return $this->created_at
            ? $this->created_at->timezone('Asia/Karachi')->format('d-M-Y h:i A')
            : '';
    }

    /** Orders a back-office user may see or change. */
    public function scopeVisibleTo($query, User $user)
    {
        if ($user->hasRole('super-admin', 'web')) {
            return $query;
        }
        if ($user->restaurant_id && ($user->hasRole('Restaurant', 'web') || ! $user->branch_id)) {
            return $query->where('restaurant_id', $user->restaurant_id);
        }

        return $user->branch_id
            ? $query->where('branch_id', $user->branch_id)
            : $query->whereRaw('1 = 0');
    }
}
