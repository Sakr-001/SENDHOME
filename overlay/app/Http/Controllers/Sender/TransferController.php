<?php

namespace App\Http\Controllers\Sender;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransfer;
use App\Models\Setting;
use App\Models\Transfer;
use App\Services\CashierAssigner;
use App\Services\FeeCalculator;
use App\Services\TransferStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = $request->user()->sentTransfers()->with('recipient.user')
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest('id')->paginate(10)->withQueryString();

        return view('transfers.index', ['transfers' => $transfers, 'title' => 'My transfers', 'filter' => true]);
    }

    public function create(Request $request)
    {
        return view('sender.transfer-form', [
            'recipients' => $request->user()->recipients()->with('user')->get(),
            'setting' => Setting::firstOrFail(),
        ]);
    }

    public function store(StoreTransfer $request, FeeCalculator $calculator)
    {
        $cents = (int) round($request->validated('usd_amount') * 100);

        $transfer = DB::transaction(function () use ($request, $calculator, $cents) {
            $transfer = Transfer::create($calculator->calculate($cents, Setting::firstOrFail()) + [
                'reference' => 'TR-'.Str::upper(Str::random(10)),
                'sender_id' => $request->user()->id,
                'recipient_id' => $request->validated('recipient_id'),
                'usd_cents' => $cents,
                'status' => 'created',
            ]);
            $transfer->statusLogs()->create(['status' => 'created', 'changed_by' => $request->user()->id]);

            return $transfer;
        });

        return redirect()->route('transfers.show', $transfer)->with('success', 'Check the amounts, then simulate the payment.');
    }

    public function pay(Request $request, Transfer $transfer, TransferStatus $status, CashierAssigner $assigner)
    {
        Gate::authorize('pay', $transfer);

        $status->move($transfer, 'usd_received', $request->user());
        $assigned = $assigner->assign($transfer, $request->user());

        return back()->with('success', $assigned ? 'Payment simulated and cashier assigned.' : 'Payment simulated. Waiting for a free cashier.');
    }

    public function cancel(Request $request, Transfer $transfer, TransferStatus $status, CashierAssigner $assigner)
    {
        Gate::authorize('cancel', $transfer);

        $status->move($transfer, 'cancelled', $request->user());
        $assigner->assignWaiting($request->user());

        return back()->with('success', 'Transfer cancelled.');
    }
}
