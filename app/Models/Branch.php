<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use SoftDeletes;

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    // App\Models\Branch.php

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Add this helper to get the primary manager easily
    public function manager()
    {
        return $this->hasOne(User::class)->latest();
    }

    protected $fillable = ['restaurant_id', 'city_id', 'area_id', 'name', 'address', 'phone', 'opening_time', 'closing_time', 'extra_delivery_fee', 'is_closed', 'close_reason', 'printer_setup_done', 'paper_width', 'printer_name'];

    public function servesAreaNormally($areaId): bool
    {
        if (! $areaId) {
            return true;
        }
        $areas = is_array($this->area_id) ? $this->area_id : (json_decode((string) $this->area_id, true) ?? []);
        $areas = array_map('strval', (array) $areas);

        return in_array((string) $areaId, $areas, true);
    }

    public function isAddressOrAreaFar($areaId, ?string $address = null): bool
    {
        if (! $this->servesAreaNormally($areaId)) {
            return true;
        }
        $addr = strtolower(trim((string) $address));
        if ($addr === '') {
            return false;
        }

        // Check if address mentions an outside city
        $outsideCities = ['hyderabad', 'latifabad', 'qasimabad', 'jamshoro', 'kotri', 'lahore', 'islamabad', 'rawalpindi', 'multan', 'faisalabad', 'peshawar', 'quetta', 'sukkur'];
        foreach ($outsideCities as $c) {
            if (str_contains($addr, $c)) {
                return true;
            }
        }

        // Check if address explicitly mentions another DB area not covered by this branch
        $allAreas = Area::where('restaurant_id', $this->restaurant_id)->get(['id', 'name']);
        foreach ($allAreas as $a) {
            $aName = strtolower(trim($a->name));
            if ($aName !== '' && str_contains($addr, $aName) && ! $this->servesAreaNormally($a->id)) {
                return true;
            }
        }

        return false;
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function isWithinOperatingHours(): bool
    {
        $open = $this->opening_time ?: '19:00:00';
        $close = $this->closing_time ?: '02:00:00';
        // Compared as text, so "9:00" must become "09:00:00".
        [$open, $close] = [date('H:i:s', strtotime($open)), date('H:i:s', strtotime($close))];
        $now = Carbon::now('Asia/Karachi')->format('H:i:s');

        if ($open < $close) {
            return $now >= $open && $now <= $close;
        }

        return $now >= $open || $now <= $close;
    }

    public function isCurrentlyOpen(): bool
    {
        return ! $this->is_closed && $this->isWithinOperatingHours();
    }

    /** Why customers cannot order from this branch right now, or null when they can. */
    public function closedMessage(): ?string
    {
        if ($this->is_closed) {
            return $this->close_reason ?: "{$this->name} is temporarily closed.";
        }

        return $this->isWithinOperatingHours()
            ? null
            : "{$this->name} is currently closed. Ordering hours: {$this->formattedHours()}.";
    }

    public function formattedHours(): string
    {
        $open = date('g:i A', strtotime($this->opening_time ?: '19:00:00'));
        $close = date('g:i A', strtotime($this->closing_time ?: '02:00:00'));

        return $open.' – '.$close;
    }
}
