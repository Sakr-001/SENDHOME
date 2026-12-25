@extends('layouts.demo')

@section('body')
<h1>Receipt (simulation)</h1>
<p>Reference: {{ $transfer->reference }}<br>Date: {{ $transfer->created_at }}<br>
From: {{ $transfer->sender->name }}<br>To: {{ $transfer->recipient->user->name }}<br>
USD: {{ \App\Services\FeeCalculator::format($transfer->usd_cents) }}<br>
Rate: {{ \App\Services\FeeCalculator::format($transfer->rate_piasters) }}<br>
Fees (EGP): {{ \App\Services\FeeCalculator::format($transfer->platform_fee + $transfer->cashier_fee) }}<br>
<strong>EGP to wallet: {{ \App\Services\FeeCalculator::format($transfer->egp_net) }}</strong></p>
<button class="btn btn-outline-secondary d-print-none" onclick="window.print()">Print</button>
@endsection
