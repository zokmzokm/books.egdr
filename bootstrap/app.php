<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['admin.password.changed' => \App\Http\Middleware\RequireAdminPasswordChange::class]);
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/library');
    })
    ->withExceptions(function ($exceptions) {})
    ->create();
