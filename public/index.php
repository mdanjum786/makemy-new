<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
// $route = $_SERVER['REQUEST_URI'];
// header("Location: $route");
// exit();

/*
|--------------------------------------------------------------------------
| Temporary: Hostinger PHP rollout guard
|--------------------------------------------------------------------------
|
| While Hostinger's PHP upgrade is in progress some requests land on an old
| PHP runtime that cannot run Laravel 13. Show a short page that reloads
| itself (up to 3 tries) instead of a raw error. Remove once fixed.
| Keep this block in old-PHP-compatible syntax.
|
*/

if (PHP_VERSION_ID < 80300) {
    header('HTTP/1.1 503 Service Unavailable');
    header('Retry-After: 3');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="robots" content="noindex">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1"><title>Loading…</title>'
        . '<style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;'
        . 'min-height:100vh;margin:0;color:#333;text-align:center}p{max-width:420px;padding:0 16px}</style></head>'
        . '<body><p id="m">Please wait, loading the page…</p><script>'
        . 'var k="phpRetry",n=parseInt(sessionStorage.getItem(k)||"0",10);'
        . 'if(n<3){sessionStorage.setItem(k,n+1);setTimeout(function(){location.reload();},2000);}'
        . 'else{sessionStorage.removeItem(k);document.getElementById("m").innerHTML='
        . '"The site is having a temporary problem. Please <a href=\"\" onclick=\"location.reload();return false;\">try again</a> in a minute.";}'
        . '</script></body></html>';
    exit;
}

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
