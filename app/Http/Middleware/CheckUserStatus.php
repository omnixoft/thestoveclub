<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
public function handle($request, Closure $next)
{
    if (auth()->check()) {
        \App\Models\Subscription::autoExpireSubscriptions();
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
            'email' => "Access Denied! Aapka account $userStatus hai."
        ]);
    }

    return $next($request);
}
}
