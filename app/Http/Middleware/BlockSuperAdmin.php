<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlockSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check karein ke user login hai
        if (Auth::check()) {
            $user = Auth::user();

            // Agar user Super Admin hai, to request ko aage janay den (Allow)
            if ($user->hasRole('super-admin')) {
                return $next($request);
            }
        }

        // Agar user Super Admin nahi hai, to dashboard bheja jaye (Block)
        return redirect()->back()
            ->with('toastr_error', 'Access Denied ');
    }
}
