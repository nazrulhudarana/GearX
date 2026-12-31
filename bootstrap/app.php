<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // 🌟 API routes এনাবল করা হলো
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 🌟 Language Switcher Middleware Class Register
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // 🌟 Spatie Role/Permission Alias
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        // 🌟 CSRF Validation Exception for Webhooks
        $middleware->validateCsrfTokens(except: [
            'api/webhooks/*',
            'webhooks/*' 
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        
        // 🌟 পারমিশন না থাকলে রিডাইরেক্ট করে এরর মেসেজ পাঠানো
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, Request $request) {
            return redirect()->route('admin.orders.index')->with('error', 'আপনার এই ফিচারে প্রবেশ করার পারমিশন নেই!');
        });

    })->create();