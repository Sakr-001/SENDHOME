@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<div class="row justify-content-center"><div class="col-lg-9"><div class="card auth-card"><div class="row g-0">
<div class="col-md-5 auth-side p-4 p-lg-5 d-none d-md-block">
    <h2 class="h3 fw-bold mb-4">Welcome back to SendHome</h2>
    <ul class="list-unstyled mb-0">
        <li>@include('partials.icon', ['name' => 'check']) Every fee shown first</li>
        <li>@include('partials.icon', ['name' => 'list']) Follow each step</li>
        <li>@include('partials.icon', ['name' => 'cash']) Receipts for everyone</li>
    </ul>
</div>
<div class="col-md-7"><div class="card-body p-4 p-lg-5">
    <h1 class="h3 mb-4">Log in</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="form-label">I am a</label>
        <div class="role-picker mb-3" role="group" aria-label="Account type">
            @foreach (['sender' => ['Sender', 'send'], 'cashier' => ['Cashier', 'cash'], 'recipient' => ['Receiver', 'wallet'], 'admin' => ['Admin', 'sliders']] as $value => [$label, $icon])
                <input type="radio" class="btn-check" name="role" id="role-{{ $value }}" value="{{ $value }}" @checked(old('role', request('role', 'sender')) === $value)>
                <label class="btn btn-outline-primary" for="role-{{ $value }}">@include('partials.icon', ['name' => $icon])<span>{{ $label }}</span></label>
            @endforeach
        </div>
        <label class="form-label" for="email">Email</label>
        <input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}" required autofocus>
        <label class="form-label" for="password">Password</label>
        <input id="password" name="password" type="password" class="form-control mb-3" required>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
        <button class="btn btn-primary btn-lg w-100">Log in</button>
    </form>
    <p class="mt-3 mb-0 small">New sender? <a href="{{ route('register') }}">Create an account</a></p>
</div></div></div></div></div></div>
@endsection
