@extends('layouts.app')
@section('title', 'Transaction')

@section('content')
@php
    $money = fn ($value) => \App\Services\FeeCalculator::format($value);
    $role = auth()->user()->role;
@endphp
<div data-status-url="{{ route('transfers.status', $transfer) }}" data-status="{{ $transfer->status }}"></div>
<h1 class="h3">{{ $transfer->reference }} @include('partials.status', ['status' => $transfer->status])</h1>
@include('partials.stepper', ['status' => $transfer->status])
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-3"><div class="table-responsive"><table class="table mb-0">
            <tr><th>Sender</th><td>{{ $transfer->sender->name }}</td></tr>
            <tr><th>Recipient</th><td>{{ $transfer->recipient->user->name }}</td></tr>
            <tr><th>Wallet</th><td>{{ $transfer->recipient->wallet_type === 'instapay' ? 'InstaPay' : 'Vodafone Cash' }}: {{ $transfer->recipient->wallet_number }}</td></tr>
            <tr><th>Cashier</th><td>{{ $transfer->cashier?->user->name ?? 'Not yet accepted' }}</td></tr>
            <tr><th>Amount</th><td>{{ $money($transfer->usd_cents) }} USD</td></tr>
            <tr><th>Rate</th><td>{{ $money($transfer->rate_piasters) }} EGP</td></tr>
            <tr><th>Gross</th><td>{{ $money($transfer->egp_gross) }} EGP</td></tr>
            <tr><th>Platform fee</th><td>{{ $money($transfer->platform_fee) }} EGP</td></tr>
            <tr><th>Cashier fee</th><td>{{ $money($transfer->cashier_fee) }} EGP</td></tr>
            <tr><th>To wallet</th><td class="fw-bold">{{ $money($transfer->egp_net) }} EGP</td></tr>
            <tr><th>Payout reference</th><td>{{ $transfer->payout_reference ?? '-' }}</td></tr>
        </table></div></div>

        @can('pay', $transfer)
            @if ($transfer->status === 'created')
                <form method="POST" action="{{ route('sender.transfers.pay', $transfer) }}" class="d-inline">@csrf<button class="btn btn-primary">Simulate USD payment</button></form>
            @endif
        @endcan
        @can('cancel', $transfer)
            @if (in_array($transfer->status, ['created', 'usd_received', 'assigned']))
                <form method="POST" action="{{ route($role.'.transfers.cancel', $transfer) }}" class="d-inline" data-confirm="Cancel this transfer?">@csrf<button class="btn btn-outline-danger">Cancel</button></form>
            @endif
        @endcan
        @can('send', $transfer)
            @if ($transfer->status === 'assigned')
                <form method="POST" action="{{ route('cashier.transfers.send', $transfer) }}" class="d-flex flex-wrap gap-2" data-confirm="Mark this transfer as sent?">
                    @csrf
                    <input name="payout_reference" class="form-control w-auto" placeholder="Simulated reference" aria-label="Payout reference" required maxlength="50">
                    <button class="btn btn-success">Mark as sent</button>
                </form>
            @endif
        @endcan
        @can('confirm', $transfer)
            @if ($transfer->status === 'sent')
                <form method="POST" action="{{ route('recipient.transfers.confirm', $transfer) }}">@csrf<button class="btn btn-success btn-lg w-100">I received it</button></form>
            @endif
        @endcan
        @if (in_array($transfer->status, ['sent', 'completed']))
            <p class="mt-3"><a href="{{ route('transfers.receipt', $transfer) }}">View receipt</a></p>
        @endif
    </div>
    <div class="col-lg-5">
        <h2 class="h5">Progress</h2>
        <ul class="timeline">
            @foreach ($transfer->statusLogs as $log)
                <li><strong>{{ \App\Models\Transfer::LABELS[$log->status] ?? $log->status }}</strong><br>
                    <span class="small text-muted">{{ $log->created_at }}@if ($role === 'admin'), by {{ $log->changedBy->name }}@endif</span></li>
            @endforeach
        </ul>
        @if ($role === 'admin')
            <h2 class="h5">Ledger</h2>
            <div class="table-responsive"><table class="table table-sm">
                <thead><tr><th>Account</th><th class="text-end">EGP</th></tr></thead>
                @forelse ($transfer->ledgerEntries as $entry)
                    <tr><td>{{ $entry->account }}</td><td class="text-end">{{ $money($entry->amount) }}</td></tr>
                @empty
                    <tr><td colspan="2" class="text-muted">No money movements yet.</td></tr>
                @endforelse
            </table></div>
        @endif
    </div>
</div>
@endsection
