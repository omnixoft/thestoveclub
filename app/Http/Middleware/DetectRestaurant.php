<?php

namespace App\Http\Middleware;

use Closure;

class DetectRestaurant
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost(); // abc.com detect karega

        // Localhost ya main domain ko skip karein taaki 'welcome' page dikh sake
        if (in_array($host, ['127.0.0.1', 'localhost', 'your-main-site.com'])) {
            return $next($request);
        }

        $restaurant = \App\Models\Restaurant::where('domain', $host)->first();

        if ($restaurant) {
            // Global access ke liye ID save karein
            config(['app.restaurant_id' => $restaurant->id]);
        } else {
            // Agar koi aisa domain hit kare jo DB mein nahi hai
            abort(404, 'Restaurant not found for this domain');
        }

        return $next($request);
    }
}
