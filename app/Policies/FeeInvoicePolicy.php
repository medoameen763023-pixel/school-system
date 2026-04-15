<?php

namespace App\Policies;

use App\Models\FeeInvoice;
use App\Models\User;

class FeeInvoicePolicy
{
    /**
     * Admin can view all invoices. Parent can view their children's invoices.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'parent']);
    }

    public function view(User $user, FeeInvoice $invoice): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        // Parent can view their child's invoice
        if ($user->role === 'parent') {
            return $user->children->contains('id', $invoice->student_id);
        }

        // Student can view own invoice
        if ($user->role === 'student') {
            return $user->student?->id === $invoice->student_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, FeeInvoice $invoice): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, FeeInvoice $invoice): bool
    {
        return $user->role === 'admin';
    }
}
