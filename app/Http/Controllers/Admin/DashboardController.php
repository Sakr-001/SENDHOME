<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LedgerEntry;
use App\Models\Transfer;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'users' => User::count(),
            'total' => Transfer::count(),
            'volumeCents' => Transfer::whereIn('status', ['sent', 'completed'])->sum('usd_cents'),
            'earnings' => LedgerEntry::where('account', 'platform')->sum('amount'),
            'byStatus' => Transfer::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'transfers' => Transfer::with('sender', 'recipient.user')->latest('id')->take(8)->get(),
        ]);
    }
}
