<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.transfers', [
            'transfers' => $this->filtered($request)->paginate(15)->withQueryString(),
        ]);
    }

    public function export(Request $request)
    {
        $transfers = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($transfers) {
            $out = fopen('php://output', 'w');
            $write = fn (array $row) => fputcsv($out, array_map(
                // stop spreadsheet programs from running a cell as a formula
                fn ($cell) => preg_match('/^[=+\-@]/', (string) $cell) ? "'".$cell : $cell,
                $row
            ), ',', '"', '');

            $write(['Reference', 'Date', 'Sender', 'Recipient', 'Cashier', 'USD', 'EGP net', 'Platform fee', 'Cashier fee', 'Status']);

            foreach ($transfers as $t) {
                $write([
                    $t->reference, $t->created_at, $t->sender->name, $t->recipient->user->name,
                    $t->cashier?->user->name, $t->usd_cents / 100, $t->egp_net / 100,
                    $t->platform_fee / 100, $t->cashier_fee / 100, $t->status,
                ]);
            }

            fclose($out);
        }, 'transfers.csv', ['Content-Type' => 'text/csv']);
    }

    private function filtered(Request $request)
    {
        $search = trim((string) $request->query('search'));

        return Transfer::with('sender', 'recipient.user', 'cashier.user')
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('reference', 'like', "%$search%")
                ->orWhereHas('sender', fn ($s) => $s->where('name', 'like', "%$search%"))
                ->orWhereHas('recipient.user', fn ($r) => $r->where('name', 'like', "%$search%"))))
            ->latest('id');
    }
}
