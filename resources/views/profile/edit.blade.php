@extends('layouts.app')
@section('title', 'My profile')

@section('content')
<h1>My profile</h1>
<div class="row g-4">
    <div class="col-md-6"><div class="card"><div class="card-body">
        <h2 class="h5">Details</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PUT')
            <label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control mb-3" value="{{ old('name', $user->name) }}" required>
            <label class="form-label" for="phone">Phone</label><input id="phone" name="phone" class="form-control mb-3" value="{{ old('phone', $user->phone) }}">
            <button class="btn btn-primary">Save</button>
        </form>
    </div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">
        <h2 class="h5">Change password</h2>
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf @method('PUT')
            <input name="current_password" type="password" class="form-control mb-3" placeholder="Current password" required>
            <input name="password" type="password" class="form-control mb-3" placeholder="New password" required minlength="8">
            <input name="password_confirmation" type="password" class="form-control mb-3" placeholder="Repeat new password" required>
            <button class="btn btn-outline-primary">Change password</button>
        </form>
    </div></div></div>
</div>
@endsection
