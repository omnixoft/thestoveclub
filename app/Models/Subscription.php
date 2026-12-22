<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'restaurant_id', 'plan_id', 'start_date', 'end_date', 'status', 'auto_renew',
    ];

    // Subscription kis restaurant ki hai
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    // Subscription mein kaunsa plan hai
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public static function autoExpireSubscriptions()
    {

        $today = date('Y-m-d');

        // 1. --- EXPIRY LOGIC ---
        // Unhe dhundo jo expire ho chuke hain (End date nikal gayi)
        $expiredSubs = self::where('end_date', '<', $today)
            ->whereIn('status', ['active', 'trial'])
            ->get();

        foreach ($expiredSubs as $sub) {
            $sub->update(['status' => 'expired']);

            \App\Models\Restaurant::where('id', $sub->restaurant_id)
                ->update(['status' => 'suspended']);

            if ($sub->restaurant) {
                \App\Models\User::where('id', $sub->restaurant->owner_id)
                    ->update(['status' => 'suspended']);
            }
        }

        // 2. --- ACTIVATION LOGIC ---
        // Unhe dhundo jinki end_date aaj ya future ki hai lekin status 'expired' para hai
        $toActivateSubs = self::where('end_date', '>=', $today)
            ->where('status', 'expired')
            ->get();

        foreach ($toActivateSubs as $sub) {
            // 1. Subscription Active karein
            $sub->update(['status' => 'active']);

            // 2. Restaurant Active karein
            \App\Models\Restaurant::where('id', $sub->restaurant_id)
                ->update(['status' => 'active']);

            // 3. User Active karein
            if ($sub->restaurant) {
                \App\Models\User::where('id', $sub->restaurant->owner_id)
                    ->update(['status' => 'active']);
            }
        }
    }
}
