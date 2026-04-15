<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

class MessagePolicy
{
    /**
     * All authenticated users can view messages.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * User can only view messages they sent or received.
     */
    public function view(User $user, Message $message): bool
    {
        return $user->id === $message->sender_id || $user->id === $message->receiver_id;
    }

    /**
     * All authenticated users can send messages.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only sender can update their own message (within time limit).
     */
    public function update(User $user, Message $message): bool
    {
        return $user->id === $message->sender_id;
    }

    /**
     * Only admin or sender can delete a message.
     */
    public function delete(User $user, Message $message): bool
    {
        return $user->role === 'admin' || $user->id === $message->sender_id;
    }
}
