<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    /**
     * Admin can view any students list.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'teacher']);
    }

    /**
     * Admin/teacher can view, student can view own.
     */
    public function view(User $user, Student $student): bool
    {
        if (in_array($user->role, ['admin', 'teacher'])) {
            return true;
        }

        // Student can view own profile
        if ($user->role === 'student') {
            return $user->student?->id === $student->id;
        }

        // Parent can view their children
        if ($user->role === 'parent') {
            return $user->parentModel?->students->contains($student->id);
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Student $student): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Student $student): bool
    {
        return $user->role === 'admin';
    }
}
