<?php

use App\Http\Middleware\AdminIdleTimeout;
use App\Http\Middleware\CaptureUtmParameters;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(SecurityHeaders::class);
        $middleware->web(append: CaptureUtmParameters::class);
        $middleware->web(prepend: EncryptCookies::class);
        $middleware->web(prepend: AddQueuedCookiesToResponse::class);
        $middleware->web(append: StartSession::class);
        $middleware->web(append: ShareErrorsFromSession::class);
        $middleware->web(append: VerifyCsrfToken::class);
        $middleware->web(append: SubstituteBindings::class);
        $middleware->alias([
            'admin.idle-timeout' => AdminIdleTimeout::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withEvents(true)->create();
