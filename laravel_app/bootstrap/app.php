<?php

use App\Http\Middleware\CheckCompanyPermission;
use App\Http\Middleware\EnsureCompanySelected;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'company.selected' => EnsureCompanySelected::class,
            'company.permission' => CheckCompanyPermission::class,
        ]);

        $middleware->statefulApi();
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

// Map public_path() to sibling htdocs/ folder for InfinityFree shared hosting
$htdocsPath = dirname(__DIR__, 2).'/htdocs';
if (is_dir($htdocsPath)) {
    $app->usePublicPath($htdocsPath);
}

return $app;
