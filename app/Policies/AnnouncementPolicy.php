<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can see announcements
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->role === 'admin';
    }
}
