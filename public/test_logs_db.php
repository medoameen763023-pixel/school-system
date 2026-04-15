<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $logs = \App\Models\ActivityLog::with('user')->orderBy('created_at', 'desc')->paginate(30);
    echo "Success! Logs count: " . $logs->count();
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
