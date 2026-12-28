<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendTransfer;
use App\Models\Transfer;
use App\Services\TransferStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = $request->user()->cashier()->firstOrFail()->transfers()
            ->whereIn('status', ['sent', 'completed'])->with('recipient.user')->latest('id')->paginate(10);

        return view('transfers.index', ['transfers' => $transfers, 'title' => 'Sent transfers', 'filter' => false]);
    }

    public function send(SendTransfer $request, Transfer $transfer, TransferStatus $status)
    {
        Gate::authorize('send', $transfer);
        $status->move($transfer, 'sent', $request->user(), $request->validated());

        return redirect()->route('cashier.dashboard')->with('success', 'Marked as sent (simulated).');
    }
}
