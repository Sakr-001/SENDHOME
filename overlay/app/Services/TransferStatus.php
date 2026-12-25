<?php

namespace App\Services;

use App\Models\Cashier;
use App\Models\LedgerEntry;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferStatus
{
    private const ALLOWED = [
        'created' => ['usd_received', 'cancelled'],
        'usd_received' => ['assigned', 'cancelled'],
        'assigned' => ['sent', 'cancelled'],
        'sent' => ['completed'],
    ];

    public function move(Transfer $transfer, string $to, User $by, array $extra = []): Transfer
    {
        return DB::transaction(function () use ($transfer, $to, $by, $extra) {
            // Re-read with a lock so two clicks cannot both succeed
            $locked = Transfer::lockForUpdate()->findOrFail($transfer->id);
            $from = $locked->status;

            if (! in_array($to, self::ALLOWED[$from] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "A transfer that is '$from' cannot become '$to'.",
                ]);
            }

            if ($to === 'cancelled' && $from === 'assigned') {
                Cashier::lockForUpdate()->findOrFail($locked->cashier_id)->increment('balance', $locked->egp_net);
                $this->record($locked, "cashier:{$locked->cashier_id}", $locked->egp_net);
            }

            if ($to === 'sent') {
                $this->record($locked, "recipient:{$locked->recipient_id}", $locked->egp_net);
                $this->record($locked, "cashier_fee:{$locked->cashier_id}", $locked->cashier_fee);
                $this->record($locked, 'platform', $locked->platform_fee);
            }

            $locked->update($extra + ['status' => $to]);
            $locked->statusLogs()->create(['status' => $to, 'changed_by' => $by->id]);

            return $locked;
        });
    }

    private function record(Transfer $transfer, string $account, int $amount): void
    {
        LedgerEntry::create(['transfer_id' => $transfer->id, 'account' => $account, 'amount' => $amount]);
    }
}
