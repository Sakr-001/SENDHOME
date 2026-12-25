@extends('layouts.demo')

@section('body')
<h1>{{ $recipient->exists ? "Edit" : "Add" }} recipient</h1>
<form method="POST" action="{{ $recipient->exists ? route("sender.recipients.update", $recipient) : route("sender.recipients.store") }}">
    @csrf
    @if ($recipient->exists) @method("PUT") @endif
    <input name="name" class="form-control mb-2" placeholder="Name" value="{{ old("name", $recipient->user?->name) }}" required>
    <input name="phone" class="form-control mb-2" placeholder="Demo phone" value="{{ old("phone", $recipient->user?->phone) }}">
    @unless ($recipient->exists)
        <input name="email" type="email" class="form-control mb-2" placeholder="Email" value="{{ old("email") }}" required>
        <input name="password" type="password" class="form-control mb-2" placeholder="Temporary password" required>
    @endunless
    <select name="wallet_type" class="form-select mb-2">
        <option value="vodafone_cash" @selected(old("wallet_type", $recipient->wallet_type) === "vodafone_cash")>Vodafone Cash (simulated)</option>
        <option value="instapay" @selected(old("wallet_type", $recipient->wallet_type) === "instapay")>InstaPay (simulated)</option>
    </select>
    <input name="wallet_number" class="form-control mb-2" placeholder="DEMO-0002" value="{{ old("wallet_number", $recipient->wallet_number) }}" required>
    <button class="btn btn-primary">Save</button>
</form>
@endsection
