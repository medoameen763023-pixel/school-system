<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'teacher', 'student', 'parent']);
    }

    public function view(User $user, Grade $grade): bool
    {
        if (in_array($user->role, ['admin', 'teacher'])) {
            return true;
        }

        if ($user->role === 'student') {
            return $user->student?->id === $grade->student_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'teacher']);
    }

    public function update(User $user, Grade $grade): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return $user->teacher?->id === $grade->recorded_by;
        }

        return false;
    }

    public function delete(User $user, Grade $grade): bool
    {
        return $user->role === 'admin';
    }
}
