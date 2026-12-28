<?php

namespace App\Policies;

use App\Models\Transfer;
use App\Models\User;

class TransferPolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_active ? null : false;
    }

    public function view(User $user, Transfer $transfer): bool
    {
        return $user->role === 'admin'
            || $this->pay($user, $transfer)
            || ($this->confirm($user, $transfer) && in_array($transfer->status, ['assigned', 'sent', 'completed'], true))
            || $this->send($user, $transfer);
    }

    public function pay(User $user, Transfer $transfer): bool
    {
        return $user->role === 'sender' && (int) $transfer->sender_id === $user->id;
    }

    public function cancel(User $user, Transfer $transfer): bool
    {
        return $user->role === 'admin' || $this->pay($user, $transfer);
    }

    public function claim(User $user, Transfer $transfer): bool
    {
        return $user->role === 'cashier' && $transfer->status === 'usd_received';
    }

    public function send(User $user, Transfer $transfer): bool
    {
        return $user->role === 'cashier'
            && $transfer->cashier !== null
            && (int) $transfer->cashier->user_id === $user->id;
    }

    public function confirm(User $user, Transfer $transfer): bool
    {
        return $user->role === 'recipient' && (int) $transfer->recipient->user_id === $user->id;
    }
}
