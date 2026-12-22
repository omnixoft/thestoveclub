<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Restaurant extends Model
{
    protected $guarded = [];

    protected $casts = [
        'theme_colors' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function banners()
    {
        return $this->hasMany(RestaurantBanner::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'restaurant_id');
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function integration()
    {
        return $this->hasOne(RestaurantIntegration::class);
    }

    public $incrementing = false;

    // Batayein ke ID string type hai
    protected $keyType = 'string';

    // Boot method taake create hote waqt UUID khud generate ho jaye
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
