@extends('layouts.app')
@section('title', 'Cashier')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Cashier dashboard</h1>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('cashier.availability') }}">@csrf<button class="btn {{ $cashier->is_available ? 'btn-success' : 'btn-outline-secondary' }}">{{ $cashier->is_available ? 'Available (click to pause)' : 'Paused (click to resume)' }}</button></form>
        <a class="btn btn-primary" href="{{ route('cashier.requests') }}">Find senders</a>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">@include('partials.stat', ['label' => 'Balance', 'value' => \App\Services\FeeCalculator::format($cashier->balance).' EGP'])</div>
    <div class="col-md-4">@include('partials.stat', ['label' => 'Fees earned today', 'value' => \App\Services\FeeCalculator::format($earnedToday).' EGP'])</div>
    <div class="col-md-4">@include('partials.stat', ['label' => 'Waiting for you to send', 'value' => $transfers->count()])</div>
</div>
<h2 class="h5">Accepted requests</h2>
@include('transfers._table')
@endsection
