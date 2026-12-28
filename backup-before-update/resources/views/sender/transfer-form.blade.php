@extends('layouts.demo')

@section('body')
<h1>New transfer</h1>
<p>Rate: {{ \App\Services\FeeCalculator::format($setting->exchange_rate_piasters) }} EGP per USD. Fees: platform {{ $setting->platform_fee_bps / 100 }}%, cashier {{ $setting->cashier_fee_bps / 100 }}%.</p>
<form method="POST" action="{{ route("sender.transfers.store") }}" data-fee-form data-rate="{{ $setting->exchange_rate_piasters }}" data-platform="{{ $setting->platform_fee_bps }}" data-cashier="{{ $setting->cashier_fee_bps }}">
    @csrf
    <select name="recipient_id" class="form-select mb-2" required>
        @foreach ($recipients as $recipient)<option value="{{ $recipient->id }}">{{ $recipient->user->name }}</option>@endforeach
    </select>
    <input name="usd_amount" type="number" step="0.01" min="1" max="5000" class="form-control mb-2" placeholder="USD" required>
    <p class="fw-bold" data-fee-output></p>
    <button class="btn btn-primary">Continue</button>
</form>
@endsection
