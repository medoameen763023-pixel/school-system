<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check user 7's role
$user7 = \App\Models\User::find(7);
echo "User 7: " . ($user7 ? $user7->name . " (role: " . $user7->role . ")" : "NOT FOUND") . "\n";

// Simulate what the student sees in inbox
echo "\n=== Student 7 INBOX (what they see) ===\n";
$inbox = \App\Models\Message::where('receiver_id', 7)
    ->whereNull('parent_id')
    ->with('sender')
    ->withCount('replies')
    ->orderBy('created_at', 'desc')
    ->get(['id','sender_id','receiver_id','subject','parent_id','is_read','created_at']);
echo $inbox->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\nInbox count: " . $inbox->count() . "\n";

// Check what messages user 7 SENT 
echo "\n=== Student 7 SENT ===\n";
$sent = \App\Models\Message::where('sender_id', 7)
    ->whereNull('parent_id')
    ->with('receiver')
    ->withCount('replies')
    ->orderBy('created_at', 'desc')
    ->get(['id','sender_id','receiver_id','subject','parent_id','is_read','created_at']);
echo $sent->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\nSent count: " . $sent->count() . "\n";

// Check ALL messages involving user 7 (including replies)
echo "\n=== ALL messages where receiver_id=7 (including replies) ===\n";
$all = \App\Models\Message::where('receiver_id', 7)
    ->orderBy('created_at', 'desc')
    ->get(['id','sender_id','receiver_id','subject','parent_id','is_read','created_at']);
echo $all->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\nTotal: " . $all->count() . "\n";

// Unread replies TO user 7 that are HIDDEN from inbox
echo "\n=== HIDDEN unread replies to user 7 ===\n";
$hidden = \App\Models\Message::where('receiver_id', 7)
    ->whereNotNull('parent_id')
    ->where('is_read', false)
    ->get(['id','sender_id','receiver_id','subject','parent_id','is_read','created_at']);
echo $hidden->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "\nHidden count: " . $hidden->count() . "\n";
