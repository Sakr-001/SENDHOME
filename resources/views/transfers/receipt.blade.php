@extends('layouts.app')
@section('title', 'Receipt')

@section('content')
@php
    $money = fn ($value) => \App\Services\FeeCalculator::format($value);
@endphp
<div class="row justify-content-center"><div class="col-md-8 col-lg-6"><div class="card"><div class="card-body">
    <h1 class="h4">Receipt (simulation)</h1>
    <table class="table">
        <tr><th>Reference</th><td>{{ $transfer->reference }}</td></tr>
        <tr><th>Date</th><td>{{ $transfer->created_at }}</td></tr>
        <tr><th>From</th><td>{{ $transfer->sender->name }}</td></tr>
        <tr><th>To</th><td>{{ $transfer->recipient->user->name }}</td></tr>
        <tr><th>Amount</th><td>{{ $money($transfer->usd_cents) }} USD</td></tr>
        <tr><th>Rate</th><td>{{ $money($transfer->rate_piasters) }} EGP</td></tr>
        <tr><th>Total fees</th><td>{{ $money($transfer->platform_fee + $transfer->cashier_fee) }} EGP</td></tr>
        <tr><th>To wallet</th><td class="fw-bold">{{ $money($transfer->egp_net) }} EGP</td></tr>
    </table>
    <button class="btn btn-outline-secondary d-print-none" data-print>Print</button>
</div></div></div></div>
@endsection
