<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $cashier = $request->user()->cashier()->firstOrFail();

        return view('cashier.dashboard', [
            'cashier' => $cashier,
            'transfers' => $cashier->transfers()->where('status', 'assigned')->with('recipient.user')->oldest('id')->get(),
            'earnedToday' => $cashier->transfers()->whereIn('status', ['sent', 'completed'])
                ->whereHas('statusLogs', fn ($query) => $query->where('status', 'sent')->whereDate('created_at', today()))
                ->sum('cashier_fee'),
        ]);
    }
}
