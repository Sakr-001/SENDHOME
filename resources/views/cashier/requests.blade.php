@extends('layouts.app')
@section('title', 'Find senders')

@section('content')
<h1>Find senders</h1>
<p class="text-muted">Your balance: {{ \App\Services\FeeCalculator::format($cashier->balance) }} EGP</p>
<form method="GET" class="input-group mb-3">
    <input name="search" class="form-control" placeholder="Search by sender name or reference" value="{{ request('search') }}">
    <button class="btn btn-outline-primary">Search</button>
</form>
<div class="row g-3">
    @forelse ($transfers as $transfer)
        <div class="col-md-6"><div class="card h-100"><div class="card-body">
            <h2 class="h5">{{ $transfer->sender->name }}</h2>
            <p class="mb-2">To {{ $transfer->recipient->user->name }} by {{ $transfer->recipient->wallet_type === 'instapay' ? 'InstaPay' : 'Vodafone Cash' }}<br>
                Send <strong>{{ \App\Services\FeeCalculator::format($transfer->egp_net) }} EGP</strong>, earn {{ \App\Services\FeeCalculator::format($transfer->cashier_fee) }} EGP<br>
                <span class="small text-muted">{{ $transfer->reference }}, {{ $transfer->created_at->diffForHumans() }}</span></p>
            <form method="POST" action="{{ route('cashier.requests.accept', $transfer) }}" data-confirm="Accept this request?">
                @csrf
                <button class="btn btn-primary" @disabled(! $cashier->is_available || $cashier->balance < $transfer->egp_net)>Accept</button>
                @if ($cashier->balance < $transfer->egp_net) <span class="small text-danger">Balance too low</span> @endif
            </form>
        </div></div></div>
    @empty
        <div class="col-12"><div class="alert alert-info">No senders are waiting right now.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $transfers->links() }}</div>
@endsection
