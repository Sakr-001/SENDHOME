<?php

namespace App\Http\Controllers\Sender;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('sender.dashboard', [
            'totalCents' => $user->sentTransfers()->whereIn('status', ['sent', 'completed'])->sum('usd_cents'),
            'transfers' => $user->sentTransfers()->with('recipient.user')->latest('id')->take(5)->get(),
        ]);
    }
}
