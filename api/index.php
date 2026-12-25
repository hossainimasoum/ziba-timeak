<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

foreach ([
    '/tmp/views',
    '/tmp/storage/app/private',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$dbConn = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'sqlite';
$dbFile = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/nobatino.sqlite';
$snapshot = __DIR__.'/../database/seed_snapshot/nobatino.sqlite';

if ($dbConn === 'sqlite' && $dbFile !== ':memory:' && (! file_exists($dbFile) || filesize($dbFile) === 0)) {
    if (file_exists($snapshot)) {
        $tmpCopy = $dbFile.'.'.getmypid().'.tmp';
        if (@copy($snapshot, $tmpCopy)) {
            @rename($tmpCopy, $dbFile);
        }
    }
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

if ($dbConn === 'sqlite' && $dbFile !== ':memory:' && (! file_exists($dbFile) || filesize($dbFile) === 0)) {
    @touch($dbFile);
    $console = $app->make(ConsoleKernel::class);
    $console->call('migrate', ['--force' => true, '--seed' => true]);
}

$app->handleRequest(Request::capture());
