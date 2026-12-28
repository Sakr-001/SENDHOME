<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['setting' => Setting::firstOrFail()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'exchange_rate' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:1000'],
            'platform_fee' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:10'],
            'cashier_fee' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:10'],
        ]);

        Setting::firstOrFail()->update([
            'exchange_rate_piasters' => (int) round($data['exchange_rate'] * 100),
            'platform_fee_bps' => (int) round($data['platform_fee'] * 100),
            'cashier_fee_bps' => (int) round($data['cashier_fee'] * 100),
        ]);

        return back()->with('success', 'Settings saved. Old transfers keep their old values.');
    }
}
