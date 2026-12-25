<?php

namespace App\Policies;

use App\Models\Recipient;
use App\Models\User;

class RecipientPolicy
{
    public function update(User $user, Recipient $recipient): bool
    {
        return $user->is_active && (int) $recipient->sender_id === $user->id;
    }

    public function delete(User $user, Recipient $recipient): bool
    {
        return $this->update($user, $recipient);
    }
}
