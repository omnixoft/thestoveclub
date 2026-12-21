<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Restaurant;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
public function rider()
{
    return $this->hasOne(Rider::class);
}
public function waiter()
{
    return $this->hasOne(Waiter::class);
}
public function cashier()
    {
        return $this->hasOne(Cashier::class, 'user_id');
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
        protected function casts(): array
        {
            return [
                'email_verified_at' => 'datetime',
                'password' => 'hashed',
            ];
        }


        public function addresses()
    {
        return $this->hasMany(CustomerAddress::class);
    }

        public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }

        public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
