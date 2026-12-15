<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpFoundation\Response;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        // Purana alias rehne den
        $middleware->alias([
          'condition.dashboard' => \App\Http\Middleware\BlockSuperAdmin::class,
      
'checkStatus' => \App\Http\Middleware\CheckUserStatus::class,
    // ✅ Spatie ka middleware
    'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'detect.restaurant' => \App\Http\Middleware\DetectRestaurant::class,

        ]);
        // Is tarah register karein taake session data available ho
        $middleware->web(append: [
            \App\Http\Middleware\CheckUserStatus::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session expired. Please refresh and try again.',
                ], Response::HTTP_UNAUTHORIZED);
            }

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Session expire ho gaya. Dobara login try karein.',
                ])
                ->with('session_expired', true);
        });
    })->create();