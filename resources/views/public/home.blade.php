@extends('layouts.app')
@section('title', 'Home')

@section('content')
<div class="hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="pill mb-3">Simulation: see every fee first</span>
            <h1 class="display-5 fw-bold">Send dollars home. <span class="accent">She gets pounds.</span></h1>
            <p class="lead">A cashier delivers the money to her wallet, and every fee is shown before you send.</p>
            @guest
                <a class="btn btn-gold btn-lg me-2 mb-2" href="{{ route('login', ['role' => 'sender']) }}">Log in as sender</a>
                <a class="btn btn-outline-light btn-lg mb-2" href="{{ route('login', ['role' => 'cashier']) }}">Log in as cashier</a>
            @else
                <a class="btn btn-gold btn-lg" href="{{ route('home') }}">Go to my dashboard</a>
            @endguest
            <svg class="route" viewBox="0 0 520 110" role="img" aria-label="Dollars go from the sender to a cashier, and pounds reach her wallet">
                <path class="path" d="M75 45 C140 0 200 0 260 45 S380 90 445 45"/>
                <circle cx="50" cy="45" r="28" fill="#ffd45a"/><text class="coin" x="50" y="52" text-anchor="middle">$</text><text x="50" y="98" text-anchor="middle">Sender</text>
                <circle cx="260" cy="45" r="28" fill="#fff"/><path d="M247 37h26v17h-26zM260 49a4 4 0 1 0 0-8 4 4 0 0 0 0 8" fill="none" stroke="#084c3e" stroke-width="2.5"/><text x="260" y="98" text-anchor="middle">Cashier</text>
                <circle cx="470" cy="45" r="28" fill="#ffd45a"/><text class="coin" x="470" y="52" text-anchor="middle">E£</text><text x="470" y="98" text-anchor="middle">Her wallet</text>
            </svg>
        </div>
        @if ($setting)
            <div class="col-lg-5">
                <div class="card text-body"><div class="card-body" data-fee-form data-rate="{{ $setting->exchange_rate_piasters }}" data-platform="{{ $setting->platform_fee_bps }}" data-cashier="{{ $setting->cashier_fee_bps }}">
                    <label class="form-label fw-bold" for="usd">How much are you sending?</label>
                    <div class="input-group mb-3"><span class="input-group-text">USD</span><input id="usd" name="usd_amount" type="number" min="1" step="0.01" class="form-control" placeholder="200"></div>
                    <input type="range" class="form-range" min="10" max="2000" step="10" value="200" data-range-for="usd" aria-label="Amount slider">
                    <div data-fee-output></div>
                </div></div>
            </div>
        @endif
    </div>
</div>
<h2 class="section-title">How it works</h2>
<div class="row g-3">
    @foreach ([['Send', 'Choose who receives the money and check the fees.', 'send'], ['A cashier accepts', 'An available cashier picks up your request and sends the pounds.', 'cash'], ['She confirms', 'The receiver confirms, and you both keep a receipt.', 'check']] as [$title, $text, $icon])
        <div class="col-md-4" data-reveal><div class="card lift h-100"><div class="card-body p-4"><span class="step-no">{{ $loop->iteration }}</span><span class="icon-circle mb-3">@include('partials.icon', ['name' => $icon])</span><h3 class="h5">{{ $title }}</h3><p class="mb-0 text-body-secondary">{{ $text }}</p></div></div></div>
    @endforeach
</div>
<h2 class="section-title">One place for everyone</h2>
<div class="row g-3">
    @foreach ([['Sender', 'Manage recipients and follow each transfer.', 'send'], ['Cashier', 'Find waiting senders and mark money as sent.', 'search'], ['Receiver', 'See incoming money and confirm it arrived.', 'wallet'], ['Admin', 'Check every transaction, rate and fee.', 'chart']] as [$title, $text, $icon])
        <div class="col-sm-6 col-lg-3" data-reveal><div class="card lift h-100 text-center"><div class="card-body p-4"><span class="icon-circle mb-3">@include('partials.icon', ['name' => $icon])</span><h3 class="h6 fw-bold">{{ $title }}</h3><p class="mb-0 small text-body-secondary">{{ $text }}</p></div></div></div>
    @endforeach
</div>
@endsection
