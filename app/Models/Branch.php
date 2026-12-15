<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
  public function restaurant() {
      return $this->belongsTo(Restaurant::class);
  }

// App\Models\Branch.php

public function users() {
    return $this->hasMany(User::class);
}

// Add this helper to get the primary manager easily
public function manager() {
    return $this->hasOne(User::class)->latest(); 
}
  protected $fillable = ['restaurant_id', 'city_id', 'area_id', 'name', 'address', 'phone', 'printer_setup_done', 'paper_width', 'printer_name'];

  public function city() { return $this->belongsTo(City::class); }
  public function area() { return $this->belongsTo(Area::class); }


}
