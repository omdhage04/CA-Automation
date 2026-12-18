<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// InfinityFree layout: Laravel core lives outside htdocs/ in ../laravel_app/
$laravelBasePath = dirname(__DIR__).'/laravel_app';

if (file_exists($maintenance = $laravelBasePath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravelBasePath.'/vendor/autoload.php';

(require_once $laravelBasePath.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
