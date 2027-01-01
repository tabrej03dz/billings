<?php

use App\Http\Middleware\ActiveBusinessFromHeader;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'active.business' => ActiveBusinessFromHeader::class,
            'integration' => \App\Http\Middleware\IntegrationToken::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        // Static blog aur tools page me CSRF token nahi hota. Is route par throttle hai aur ye sirf lead likhta hai.
        $middleware->validateCsrfTokens(except: ['website-lead']);

        $middleware->appendToGroup('web', [
            \App\Http\Middleware\TrackUserActivity::class,
            \App\Http\Middleware\PageAccess::class,
        ]);

        $middleware->appendToGroup('api', [
            \App\Http\Middleware\PageAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
