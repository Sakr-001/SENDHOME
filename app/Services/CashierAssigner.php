<?php

namespace App\Services;

use App\Models\Cashier;
use App\Models\LedgerEntry;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** A cashier picks a paid request. The money is reserved at that moment. */
class CashierAssigner
{
    public function __construct(private TransferStatus $status) {}

    public function claim(Transfer $transfer, User $user): void
    {
        DB::transaction(function () use ($transfer, $user) {
            $locked = Transfer::lockForUpdate()->findOrFail($transfer->id);
            $cashier = Cashier::where('user_id', $user->id)->lockForUpdate()->firstOrFail();

            $problem = match (true) {
                $locked->status !== 'usd_received' => 'This request was already taken or cancelled.',
                ! $cashier->is_available => 'Set yourself to available first.',
                $cashier->balance < $locked->egp_net => 'Your balance is too low for this request.',
                default => null,
            };

            if ($problem) {
                throw ValidationException::withMessages(['status' => $problem]);
            }

            $cashier->decrement('balance', $locked->egp_net);
            LedgerEntry::create([
                'transfer_id' => $locked->id,
                'account' => "cashier:{$cashier->id}",
                'amount' => -$locked->egp_net,
            ]);
            $this->status->move($locked, 'assigned', $user, ['cashier_id' => $cashier->id]);
        });
    }
}
