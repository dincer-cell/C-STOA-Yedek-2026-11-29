<?php

// IHS: bu dosya httpdocs/index.php olarak yüklenir.
// Uygulama dosyaları web kökünün dışındaki ../stoa-app klasöründedir.

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$app = __DIR__.'/../stoa-app';

if (file_exists($maintenance = $app.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $app.'/vendor/autoload.php';

/** @var Application $application */
$application = require_once $app.'/bootstrap/app.php';
$application->usePublicPath(__DIR__);

$application->handleRequest(Request::capture());
