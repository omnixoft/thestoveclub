<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Pehle credentials check karein (Email/Password)
        $request->authenticate();

        // 2. User object lein
        $user = Auth::user();

        // 3. Status check karein
        if ($user->status !== 'active') {
            $currentStatus = $user->status;

            // Sabse eham: Session aur Auth dono ko clear karein
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => "Aapka account filhal $currentStatus hai. Meharbani farmakar admin se rabta karein.",
            ]);
        }

        // 4. Agar active hai toh session regenerate karein
        $request->session()->regenerate();

        // 5. Role based redirection
        if ($user->hasRole('super-admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('branch')) {
            return redirect()->route('branch.dashboard');
        }

        if ($user->hasRole('Restaurant')) {
            return redirect()->route('restaurant.dashboard');
        }
        if ($user->hasRole('branch-cashier')) {
            return redirect()->route('orders.pos.index');
        }

        // Kitchen, rider and waiter work from the staff app; there is no web screen for them.
        if ($user->hasAnyRole(['rider', 'waiter', 'branch-kitchen'])) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Please sign in from the staff app.']);
        }

        if ($user->hasRole('user')) {
            return redirect()->intended(route('restaurant.home'));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
