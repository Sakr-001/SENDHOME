<?php

namespace App\Http\Controllers\Sender;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRecipient;
use App\Models\Recipient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class RecipientController extends Controller
{
    public function index(Request $request)
    {
        return view('sender.recipients', ['recipients' => $request->user()->recipients()->with('user')->get()]);
    }

    public function create()
    {
        return view('sender.recipient-form', ['recipient' => new Recipient]);
    }

    public function store(StoreRecipient $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $user = new User;
            $user->fill(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null, 'password' => $data['password']]);
            $user->role = 'recipient';
            $user->save();

            $request->user()->recipients()->create([
                'user_id' => $user->id,
                'wallet_type' => $data['wallet_type'],
                'wallet_number' => $data['wallet_number'],
            ]);
        });

        return redirect()->route('sender.recipients.index')->with('success', 'Recipient added.');
    }

    public function edit(Recipient $recipient)
    {
        Gate::authorize('update', $recipient);

        return view('sender.recipient-form', ['recipient' => $recipient]);
    }

    public function update(StoreRecipient $request, Recipient $recipient)
    {
        Gate::authorize('update', $recipient);
        $data = $request->validated();

        $recipient->user->update(['name' => $data['name'], 'phone' => $data['phone'] ?? null]);
        $recipient->update(['wallet_type' => $data['wallet_type'], 'wallet_number' => $data['wallet_number']]);

        return redirect()->route('sender.recipients.index')->with('success', 'Recipient updated.');
    }

    public function destroy(Recipient $recipient)
    {
        Gate::authorize('delete', $recipient);

        if ($recipient->transfers()->exists()) {
            return back()->withErrors(['recipient' => 'This recipient has transfers and cannot be deleted.']);
        }

        DB::transaction(function () use ($recipient) {
            $user = $recipient->user;
            $recipient->delete();

            if (! $user->recipientProfiles()->exists()) {
                $user->delete();
            }
        });

        return back()->with('success', 'Recipient deleted.');
    }
}
