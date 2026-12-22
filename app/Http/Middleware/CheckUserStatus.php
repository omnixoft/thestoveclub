<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // At most once every 10 minutes, not on every request.
        if (auth()->check() && Cache::add('subscriptions:expiry-check', true, 600)) {
            Subscription::autoExpireSubscriptions();
        }
        // 1. Check karein ke user login hai
        // 2. Check karein ke status 'active' NAHI hai
        if (auth()->check() && auth()->user()->status !== 'active') {

            $userStatus = auth()->user()->status; // pending ya suspended

            auth()->logout(); // Foran logout karein

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // SweetAlert dikhane ke liye error ke sath bhejien
            return redirect()->route('login')->withErrors([
                'email' => "Access Denied! Aapka account $userStatus hai.",
            ]);
        }

        return $next($request);
    }
}
