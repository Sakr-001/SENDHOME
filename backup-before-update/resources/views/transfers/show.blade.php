@extends('layouts.demo')

@section('body')
<div data-status-url="{{ route('transfers.status', $transfer) }}" data-status="{{ $transfer->status }}"></div>
@php
    $money = fn ($value) => \App\Services\FeeCalculator::format($value);
@endphp
<h1>{{ $transfer->reference }} <span class="badge bg-secondary">{{ $transfer->status }}</span></h1>
<table class="table w-auto">
    <tr><th>From</th><td>{{ $transfer->sender->name }}</td></tr>
    <tr><th>To</th><td>{{ $transfer->recipient->user->name }} ({{ $transfer->recipient->wallet_type }}: {{ $transfer->recipient->wallet_number }})</td></tr>
    <tr><th>USD</th><td>{{ $money($transfer->usd_cents) }}</td></tr>
    <tr><th>Rate</th><td>{{ $money($transfer->rate_piasters) }}</td></tr>
    <tr><th>Gross EGP</th><td>{{ $money($transfer->egp_gross) }}</td></tr>
    <tr><th>Platform fee</th><td>{{ $money($transfer->platform_fee) }}</td></tr>
    <tr><th>Cashier fee</th><td>{{ $money($transfer->cashier_fee) }}</td></tr>
    <tr><th>EGP to wallet</th><td><strong>{{ $money($transfer->egp_net) }}</strong></td></tr>
    <tr><th>Payout reference</th><td>{{ $transfer->payout_reference ?? "-" }}</td></tr>
</table>

@can("pay", $transfer)
    @if ($transfer->status === "created")
        <form method="POST" action="{{ route("sender.transfers.pay", $transfer) }}" class="d-inline">@csrf<button class="btn btn-primary">Simulate USD payment</button></form>
    @endif
@endcan
@can("cancel", $transfer)
    @if (in_array($transfer->status, ["created", "usd_received", "assigned"]))
        <form method="POST" action="{{ route(auth()->user()->role.".transfers.cancel", $transfer) }}" class="d-inline" onsubmit="return confirm('Cancel this transfer?')">@csrf<button class="btn btn-outline-danger">Cancel</button></form>
    @endif
@endcan
@can("send", $transfer)
    @if ($transfer->status === "assigned")
        <form method="POST" action="{{ route("cashier.transfers.send", $transfer) }}" class="d-flex gap-2" onsubmit="return confirm('Mark as sent?')">@csrf
            <input name="payout_reference" class="form-control w-auto" placeholder="Simulated reference" required>
            <button class="btn btn-success">Mark as sent</button>
        </form>
    @endif
@endcan
@can("confirm", $transfer)
    @if ($transfer->status === "sent")
        <form method="POST" action="{{ route("recipient.transfers.confirm", $transfer) }}">@csrf<button class="btn btn-success btn-lg">I received it</button></form>
    @endif
@endcan
@if (in_array($transfer->status, ["sent", "completed"]))
    <p class="mt-3"><a href="{{ route("transfers.receipt", $transfer) }}">Receipt</a></p>
@endif

<h2 class="h5 mt-4">Status history</h2>
<ul>@foreach ($transfer->statusLogs as $log)<li>{{ $log->status }}, {{ $log->created_at }}</li>@endforeach</ul>
@endsection
