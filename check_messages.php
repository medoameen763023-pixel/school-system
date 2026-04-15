<?php
// Quick diagnostic script to check messages in database
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Last 10 Messages ===\n";
$messages = \App\Models\Message::latest()->take(10)->get(['id','sender_id','receiver_id','subject','parent_id','is_read','created_at']);
echo $messages->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

echo "\n\n=== Users with role 'student' ===\n";
$students = \App\Models\User::where('role', 'student')->take(5)->get(['id', 'name', 'role']);
echo $students->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

echo "\n\n=== Messages where receiver is a student ===\n";
$studentIds = \App\Models\User::where('role', 'student')->pluck('id');
$studentMessages = \App\Models\Message::whereIn('receiver_id', $studentIds)->latest()->take(10)->get(['id','sender_id','receiver_id','subject','parent_id','is_read','created_at']);
echo $studentMessages->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\nCount: " . $studentMessages->count() . "\n";
