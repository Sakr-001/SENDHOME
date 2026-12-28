@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card shadow-sm"><div class="card-body p-4">
    <h1 class="h3 mb-3">Register as a sender</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control mb-3" value="{{ old('name') }}" required>
        <label class="form-label" for="email">Email</label><input id="email" name="email" type="email" class="form-control mb-3" value="{{ old('email') }}" required>
        <label class="form-label" for="password">Password (8 characters or more)</label><input id="password" name="password" type="password" class="form-control mb-3" required minlength="8">
        <label class="form-label" for="password_confirmation">Repeat password</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-control mb-3" required>
        <button class="btn btn-primary w-100">Create account</button>
    </form>
</div></div></div></div>
@endsection
