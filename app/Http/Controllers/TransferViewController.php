<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use Illuminate\Support\Facades\Gate;

/** Pages shared by every role. */
class TransferViewController extends Controller
{
    public function show(Transfer $transfer)
    {
        Gate::authorize('view', $transfer);

        return view('transfers.show', ['transfer' => $transfer->load('recipient.user', 'sender', 'cashier.user', 'statusLogs.changedBy', 'ledgerEntries')]);
    }

    public function receipt(Transfer $transfer)
    {
        Gate::authorize('view', $transfer);
        abort_unless(in_array($transfer->status, ['sent', 'completed'], true), 404);

        return view('transfers.receipt', ['transfer' => $transfer->load('recipient.user', 'sender')]);
    }

    public function status(Transfer $transfer)
    {
        Gate::authorize('view', $transfer);

        return response()->json(['status' => $transfer->status]);
    }
}
