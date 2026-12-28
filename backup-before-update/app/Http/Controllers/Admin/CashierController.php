<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cashier;
use App\Models\LedgerEntry;
use App\Models\User;
use App\Services\CashierAssigner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function index()
    {
        return view('admin.cashiers', ['cashiers' => Cashier::with('user')->get()]);
    }

    public function store(Request $request, CashierAssigner $assigner)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'balance' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:10000000'],
        ]);

        DB::transaction(function () use ($data) {
            $user = new User;
            $user->fill(['name' => $data['name'], 'email' => $data['email'], 'password' => $data['password']]);
            $user->role = 'cashier';
            $user->save();

            $balance = (int) round($data['balance'] * 100);
            $cashier = $user->cashier()->create(['balance' => $balance, 'is_available' => true]);
            LedgerEntry::create(['account' => "cashier:{$cashier->id}", 'amount' => $balance]);
        });

        $assigner->assignWaiting($request->user());

        return back()->with('success', 'Cashier added.');
    }

    public function update(Request $request, Cashier $cashier, CashierAssigner $assigner)
    {
        $data = $request->validate([
            'balance' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:10000000'],
            'is_available' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($data, $cashier) {
            $locked = Cashier::lockForUpdate()->findOrFail($cashier->id);
            $balance = (int) round($data['balance'] * 100);

            if ($balance !== (int) $locked->balance) {
                LedgerEntry::create(['account' => "cashier:{$locked->id}", 'amount' => $balance - $locked->balance]);
            }

            $locked->update(['balance' => $balance, 'is_available' => (bool) $data['is_available']]);
        });

        $assigner->assignWaiting($request->user());

        return back()->with('success', 'Cashier updated.');
    }
}
