<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Restaurant;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
  public function boot()
{
    if ($this->app->environment('production')) {
        \Illuminate\Support\Facades\URL::forceScheme('https');
    }

    Paginator::useBootstrap();

    View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                
                // User ke restaurant ka data fetch karein
                // Maan lijiye ke user model mein 'restaurant_id' ka column hai
                $restaurant = Restaurant::find($user->restaurant_id);

                if ($restaurant && $restaurant->logo) {
                    $brandLogo = asset('public/restaurant/logos/' . $restaurant->logo);
                } else {
                    // Default logo agar restaurant ka apna logo na ho
                    $brandLogo = asset('public/assets/teamuran/teamuran.png');
                }

                $view->with('brandLogo', $brandLogo);
            } else {
                // Guests ke liye default logo
                $view->with('brandLogo', asset('public/assets/teamuran/teamuran.png'));
            }
        });
}
}
