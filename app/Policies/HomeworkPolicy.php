<?php

namespace App\Policies;

use App\Models\Homework;
use App\Models\User;

class HomeworkPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'teacher', 'student', 'parent']);
    }

    public function view(User $user, Homework $homework): bool
    {
        return in_array($user->role, ['admin', 'teacher', 'student', 'parent']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Teacher can only update their own homework, admin can update all.
     */
    public function update(User $user, Homework $homework): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return $user->teacher?->id === $homework->teacher_id;
        }

        return false;
    }

    public function delete(User $user, Homework $homework): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'teacher') {
            return $user->teacher?->id === $homework->teacher_id;
        }

        return false;
    }
}
