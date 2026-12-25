@extends('layouts.demo')

@section('body')
<h1>Cashiers</h1>
@foreach ($cashiers as $cashier)
<form method="POST" action="{{ route("admin.cashiers.update", $cashier) }}" class="d-flex gap-2 mb-2">
    @csrf @method("PUT")
    <span class="me-auto">{{ $cashier->user->name }}</span>
    <input name="balance" type="number" step="0.01" min="0" class="form-control w-auto" value="{{ $cashier->balance / 100 }}">
    <select name="is_available" class="form-select w-auto">
        <option value="1" @selected($cashier->is_available)>Available</option>
        <option value="0" @selected(! $cashier->is_available)>Unavailable</option>
    </select>
    <button class="btn btn-outline-primary">Save</button>
</form>
@endforeach
<h2 class="h5 mt-4">Add cashier</h2>
<form method="POST" action="{{ route("admin.cashiers.store") }}">
    @csrf
    <input name="name" class="form-control mb-2" placeholder="Name" required>
    <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
    <input name="balance" type="number" step="0.01" min="0" class="form-control mb-2" placeholder="Balance in EGP" required>
    <button class="btn btn-primary">Add</button>
</form>
@endsection
