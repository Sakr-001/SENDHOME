<?php

namespace App\Http\Controllers\Recipient;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Services\TransferStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = Transfer::whereHas('recipient', fn ($query) => $query->where('user_id', $request->user()->id))
            ->whereIn('status', ['assigned', 'sent', 'completed'])
            ->with('recipient.user')->latest('id')->paginate(10);

        return view('transfers.index', ['transfers' => $transfers, 'title' => 'Money coming to me', 'filter' => false]);
    }

    public function confirm(Request $request, Transfer $transfer, TransferStatus $status)
    {
        Gate::authorize('confirm', $transfer);
        $status->move($transfer, 'completed', $request->user());

        return back()->with('success', 'Thank you. Receipt confirmed.');
    }
}
