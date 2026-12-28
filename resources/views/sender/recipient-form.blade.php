@extends('layouts.app')
@section('title', 'Recipient')

@section('content')
<div class="row justify-content-center"><div class="col-md-8 col-lg-6">
<h1>{{ $recipient->exists ? 'Edit' : 'Add' }} recipient</h1>
<form method="POST" action="{{ $recipient->exists ? route('sender.recipients.update', $recipient) : route('sender.recipients.store') }}" class="card card-body">
    @csrf
    @if ($recipient->exists) @method('PUT') @endif
    <label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control mb-3" value="{{ old('name', $recipient->user?->name) }}" required>
    <label class="form-label" for="phone">Demo phone</label><input id="phone" name="phone" class="form-control mb-3" value="{{ old('phone', $recipient->user?->phone) }}">
    @unless ($recipient->exists)
        <label class="form-label" for="email">Email (to log in)</label><input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}" required>
        <label class="form-label" for="password">Temporary password</label><input id="password" name="password" type="password" class="form-control mb-3" required minlength="8">
    @endunless
    <label class="form-label" for="wallet_type">Wallet</label>
    <select id="wallet_type" name="wallet_type" class="form-select mb-3">
        <option value="vodafone_cash" @selected(old('wallet_type', $recipient->wallet_type) === 'vodafone_cash')>Vodafone Cash (simulated)</option>
        <option value="instapay" @selected(old('wallet_type', $recipient->wallet_type) === 'instapay')>InstaPay (simulated)</option>
    </select>
    <label class="form-label" for="wallet_number">Demo wallet number</label>
    <input id="wallet_number" name="wallet_number" class="form-control" placeholder="DEMO-0002" pattern="DEMO-[0-9A-Za-z]{1,20}" value="{{ old('wallet_number', $recipient->wallet_number) }}" required>
    <div class="form-text mb-3">Must start with DEMO- so no real number is stored.</div>
    <button class="btn btn-primary">Save</button>
</form>
</div></div>
@endsection
