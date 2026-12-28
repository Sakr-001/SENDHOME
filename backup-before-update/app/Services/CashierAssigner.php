<?php

namespace App\Services;

use App\Models\Cashier;
use App\Models\LedgerEntry;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CashierAssigner
{
    public function __construct(private TransferStatus $status) {}

    /** Returns false if the transfer has to keep waiting. */
    public function assign(Transfer $transfer, User $by): bool
    {
        return DB::transaction(function () use ($transfer, $by) {
            $locked = Transfer::lockForUpdate()->findOrFail($transfer->id);

            if ($locked->status !== 'usd_received') {
                return false;
            }

            $cashier = Cashier::where('is_available', true)
                ->where('balance', '>=', $locked->egp_net)
                ->whereHas('user', fn ($query) => $query->where('is_active', true))
                ->orderByDesc('balance')
                ->lockForUpdate()
                ->first();

            if (! $cashier) {
                return false;
            }

            $cashier->decrement('balance', $locked->egp_net);
            LedgerEntry::create([
                'transfer_id' => $locked->id,
                'account' => "cashier:{$cashier->id}",
                'amount' => -$locked->egp_net,
            ]);
            $this->status->move($locked, 'assigned', $by, ['cashier_id' => $cashier->id]);

            return true;
        });
    }

    /** Try again for transfers that found no cashier. */
    public function assignWaiting(User $by): void
    {
        Transfer::where('status', 'usd_received')->oldest('id')->get()
            ->each(fn (Transfer $transfer) => $this->assign($transfer, $by));
    }
}
