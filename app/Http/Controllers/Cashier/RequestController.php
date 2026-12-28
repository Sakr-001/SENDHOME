<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Services\CashierAssigner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RequestController extends Controller
{
    /** Senders whose payment arrived and who still need a cashier. */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $transfers = Transfer::where('status', 'usd_received')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('reference', 'like', "%$search%")
                ->orWhereHas('sender', fn ($s) => $s->where('name', 'like', "%$search%"))))
            ->with('sender', 'recipient.user')->oldest('id')->paginate(10)->withQueryString();

        return view('cashier.requests', [
            'transfers' => $transfers,
            'cashier' => $request->user()->cashier()->firstOrFail(),
        ]);
    }

    public function accept(Request $request, Transfer $transfer, CashierAssigner $assigner)
    {
        $assigner->claim($transfer, $request->user());

        return redirect()->route('transfers.show', $transfer)->with('success', 'Request accepted. Send the money, then mark it as sent.');
    }

    public function availability(Request $request)
    {
        $cashier = $request->user()->cashier()->firstOrFail();
        $cashier->update(['is_available' => ! $cashier->is_available]);

        return back()->with('success', 'Availability updated.');
    }
}
