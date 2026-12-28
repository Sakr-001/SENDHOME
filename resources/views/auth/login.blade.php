@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
    <h1 class="h3 mb-3">Log in</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="form-label">I am a</label>
        <div class="btn-group w-100 mb-3" role="group">
            @foreach (['sender' => 'Sender', 'cashier' => 'Cashier', 'recipient' => 'Receiver', 'admin' => 'Admin'] as $value => $label)
                <input type="radio" class="btn-check" name="role" id="role-{{ $value }}" value="{{ $value }}" @checked(old('role', request('role', 'sender')) === $value)>
                <label class="btn btn-outline-primary" for="role-{{ $value }}">{{ $label }}</label>
            @endforeach
        </div>
        <label class="form-label" for="email">Email</label>
        <input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}" required autofocus>
        <label class="form-label" for="password">Password</label>
        <input id="password" name="password" type="password" class="form-control mb-3" required>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
        <button class="btn btn-primary w-100">Log in</button>
    </form>
    <p class="mt-3 mb-0 small">New sender? <a href="{{ route('register') }}">Create an account</a></p>
</div></div></div></div>
@endsection
