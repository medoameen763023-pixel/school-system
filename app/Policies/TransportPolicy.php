<?php

namespace App\Policies;

use App\Models\TransportRoute;
use App\Models\User;

class TransportPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'student', 'parent']);
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, TransportRoute $route): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, TransportRoute $route): bool
    {
        return $user->role === 'admin';
    }
}
