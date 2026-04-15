<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'localize' => \App\Http\Middleware\LocalizationMiddleware::class,
            'security_headers' => \App\Http\Middleware\SecurityHeadersMiddleware::class,
            'check_role' => \App\Http\Middleware\RoleMiddleware::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'super_admin' => \App\Http\Middleware\SuperAdminOnly::class,
            'two_factor' => \App\Http\Middleware\TwoFactorMiddleware::class, // وسيط المصادقة الثنائية
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\LocalizationMiddleware::class,
            \App\Http\Middleware\SecurityHeadersMiddleware::class,
            \App\Http\Middleware\TwoFactorMiddleware::class, // التحقق من 2FA تلقائياً في كل طلب
        ]);

        // Rate limiting is configured via RouteServiceProvider or route middleware
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Log 404s in production for monitoring
        $exceptions->reportable(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            // Let Laravel handle logging
        });

        // Custom rendering for API-like requests
        $exceptions->renderable(function (TooManyRequestsHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => __('Too many requests. Please try again later.'),
                ], 429);
            }
        });
    })->create();
