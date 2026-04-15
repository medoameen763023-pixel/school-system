<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = \App\Models\ActivityLog::count();
echo "Total logs in DB: " . $count . "\n";

// Let's create a test log to see if it shows up
if ($count == 0) {
    \App\Models\ActivityLog::create([
        'user_id' => 1, // Assuming admin is 1
        'action' => 'test_action',
        'details' => 'This is a test log to verify the page works',
        'target_type' => 'App\Models\User',
        'target_id' => 1,
        'ip_address' => '127.0.0.1'
    ]);
    echo "Created a test log.\n";
}
