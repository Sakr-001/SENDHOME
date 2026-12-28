@extends('layouts.app')
@section('title', 'Cashiers')

@section('content')
<h1>Cashiers</h1>
@foreach ($cashiers as $cashier)
<form method="POST" action="{{ route('admin.cashiers.update', $cashier) }}" class="card card-body mb-2" data-confirm="Save this cashier?">
    @csrf @method('PUT')
    <div class="row g-2 align-items-center">
        <div class="col-md-4 fw-bold">{{ $cashier->user->name }}</div>
        <div class="col-md-4"><div class="input-group"><span class="input-group-text">EGP</span><input name="balance" type="number" step="0.01" min="0" class="form-control" value="{{ $cashier->balance / 100 }}" aria-label="Balance"></div></div>
        <div class="col-md-2"><select name="is_available" class="form-select" aria-label="Availability">
            <option value="1" @selected($cashier->is_available)>Available</option>
            <option value="0" @selected(! $cashier->is_available)>Paused</option>
        </select></div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Save</button></div>
    </div>
</form>
@endforeach
<h2 class="h5 mt-4">Add cashier</h2>
<form method="POST" action="{{ route('admin.cashiers.store') }}" class="card card-body">
    @csrf
    <div class="row g-2">
        <div class="col-md-6"><input name="name" class="form-control" placeholder="Name" required></div>
        <div class="col-md-6"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
        <div class="col-md-6"><input name="password" type="password" class="form-control" placeholder="Password" required minlength="8"></div>
        <div class="col-md-6"><input name="balance" type="number" step="0.01" min="0" class="form-control" placeholder="Balance in EGP" required></div>
    </div>
    <div><button class="btn btn-primary mt-3">Add cashier</button></div>
</form>
@endsection
