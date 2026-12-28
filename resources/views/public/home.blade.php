@extends('layouts.app')
@section('title', 'Home')

@section('content')
<div class="hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="display-5 fw-bold">Send dollars home. She gets pounds.</h1>
            <p class="lead">A cashier delivers the money to her wallet, and every fee is shown before you send.</p>
            @guest
                <a class="btn btn-light btn-lg me-2 mb-2" href="{{ route('login', ['role' => 'sender']) }}">Log in as sender</a>
                <a class="btn btn-outline-light btn-lg mb-2" href="{{ route('login', ['role' => 'cashier']) }}">Log in as cashier</a>
            @else
                <a class="btn btn-light btn-lg" href="{{ route('home') }}">Go to my dashboard</a>
            @endguest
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
<div class="row g-3">
    @foreach ([['1. Send', 'Choose who receives the money and check the fees.'], ['2. A cashier accepts', 'An available cashier picks up your request and sends the pounds.'], ['3. She confirms', 'The receiver confirms, and you both keep a receipt.']] as [$title, $text])
        <div class="col-md-4"><div class="card lift h-100"><div class="card-body"><span class="icon-circle mb-2">@include('partials.icon', ['name' => ['send', 'cash', 'check'][$loop->index]])</span><h2 class="h5">{{ $title }}</h2><p class="mb-0">{{ $text }}</p></div></div></div>
    @endforeach
</div>
@endsection
