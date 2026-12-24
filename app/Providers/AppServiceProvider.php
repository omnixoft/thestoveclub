<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\Restaurant;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
            URL::forceScheme('https');
        }

        Paginator::useBootstrap();

        View::composer('restourent.website.layouts.app', fn ($view) => $view->with(
            'siteHours', Branch::orderBy('id')->first()?->formattedHours()
        ));

        // Runs for every view and partial, so look each restaurant's logo up only once.
        $logos = [];
        View::composer('*', function ($view) use (&$logos) {
            $id = (string) Auth::user()?->restaurant_id;
            $logos[$id] ??= ($logo = $id ? Restaurant::find($id)?->logo : null)
                ? asset('public/restaurant/logos/'.$logo)
                : asset('public/assets/teamuran/teamuran.png');

            $view->with('brandLogo', $logos[$id]);
        });
    }
}
