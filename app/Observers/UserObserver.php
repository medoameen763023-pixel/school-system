<?php

namespace App\Observers;

use App\Models\User;
use App\Models\ActivityLog;

class UserObserver
{
    public function created(User $user): void
    {
        ActivityLog::create([
            'user_id' => auth()->id() ?? $user->id,
            'action' => 'user_created',
            'details' => "New user created: {$user->name} (Role: {$user->role})",
            'target_type' => 'App\Models\User',
            'target_id' => $user->id,
        ]);
    }

    public function updated(User $user): void
    {
        // Skip if only timestamps or remember_token changed
        $significant = array_diff(
            array_keys($user->getDirty()),
            ['updated_at', 'remember_token']
        );

        if (empty($significant)) return;

        ActivityLog::create([
            'user_id' => auth()->id() ?? $user->id,
            'action' => 'user_updated',
            'details' => "User updated: {$user->name} - Changed: " . implode(', ', $significant),
            'target_type' => 'App\Models\User',
            'target_id' => $user->id,
        ]);
    }

    public function deleted(User $user): void
    {
        $loggerId = auth()->id() ?? 1;

        if ($loggerId === $user->id || !\App\Models\User::find($loggerId)) {
            return;
        }

        ActivityLog::create([
            'user_id' => $loggerId,
            'action' => 'user_deleted',
            'details' => "User deleted: {$user->name} (Role: {$user->role})",
            'target_type' => 'App\Models\User',
            'target_id' => $user->id,
        ]);
    }
}
