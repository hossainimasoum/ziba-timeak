<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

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

// Prefer shared cloud Postgres if attached in Vercel Storage (prevents multi-container SQLite split-brain)
$pgUrl = '';
foreach (['DB_URL', 'POSTGRES_URL', 'DATABASE_URL', 'STORAGE_POSTGRES_URL'] as $envKey) {
    $candidate = $_ENV[$envKey] ?? $_SERVER[$envKey] ?? getenv($envKey);
    if (is_string($candidate) && $candidate !== '' && str_starts_with($candidate, 'postgres')) {
        $pgUrl = $candidate;
        break;
    }
}

if ($pgUrl !== '') {
    $_ENV['DB_CONNECTION'] = 'pgsql';
    $_SERVER['DB_CONNECTION'] = 'pgsql';
    putenv('DB_CONNECTION=pgsql');
    $_ENV['DB_URL'] = $pgUrl;
    $_SERVER['DB_URL'] = $pgUrl;
    putenv('DB_URL=' . $pgUrl);
    if (is_file('/tmp/config.php')) {
        @unlink('/tmp/config.php');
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

if ($dbConn === 'pgsql') {
    try {
        if (! Schema::connection('pgsql')->hasTable('users')) {
            $console = $app->make(ConsoleKernel::class);
            $console->call('migrate', ['--force' => true, '--seed' => true]);
        }
    } catch (\Throwable $e) {
        // Defer cleanly to Laravel request error handler/logging if connection fails
    }
} elseif ($dbConn === 'sqlite' && $dbFile !== ':memory:' && (! file_exists($dbFile) || filesize($dbFile) === 0)) {
    @touch($dbFile);
    $console = $app->make(ConsoleKernel::class);
    $console->call('migrate', ['--force' => true, '--seed' => true]);
}

$app->handleRequest(Request::capture());
