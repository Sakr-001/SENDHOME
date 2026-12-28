@extends('layouts.app')
@section('title', 'Send money')

@section('content')
<div class="row justify-content-center"><div class="col-md-8 col-lg-6">
<h1>Send money</h1>
@if ($recipients->isEmpty())
    <div class="alert alert-info">Add a recipient first. <a href="{{ route('sender.recipients.create') }}">Add recipient</a></div>
@else
    <form method="POST" action="{{ route('sender.transfers.store') }}" class="card card-body" data-fee-form data-rate="{{ $setting->exchange_rate_piasters }}" data-platform="{{ $setting->platform_fee_bps }}" data-cashier="{{ $setting->cashier_fee_bps }}">
        @csrf
        <label class="form-label" for="recipient_id">Send to</label>
        <select id="recipient_id" name="recipient_id" class="form-select mb-3" required>
            @foreach ($recipients as $recipient)<option value="{{ $recipient->id }}" @selected(old('recipient_id') == $recipient->id)>{{ $recipient->user->name }}</option>@endforeach
        </select>
        <label class="form-label" for="usd_amount">Amount</label>
        <div class="input-group mb-2"><span class="input-group-text">USD</span><input id="usd_amount" name="usd_amount" type="number" step="0.01" min="1" max="5000" class="form-control form-control-lg" value="{{ old('usd_amount') }}" required></div>
        <div class="small text-muted mb-3">Rate {{ \App\Services\FeeCalculator::format($setting->exchange_rate_piasters) }} EGP per USD. Platform fee {{ $setting->platform_fee_bps / 100 }}%, cashier fee {{ $setting->cashier_fee_bps / 100 }}%.</div>
        <div data-fee-output class="mb-3"></div>
        <button class="btn btn-primary btn-lg">Review transfer</button>
    </form>
@endif
</div></div>
@endsection
