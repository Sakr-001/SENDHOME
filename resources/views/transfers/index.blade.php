@extends('layouts.app')
@section('title', 'Transactions')

@section('content')
<h1>{{ $title }}</h1>
@if ($filter)
<form method="GET" class="d-flex gap-2 mb-3">
    <select name="status" class="form-select w-auto" aria-label="Status">
        <option value="">All statuses</option>
        @foreach (\App\Models\Transfer::LABELS as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>
@endif
@include('transfers._table')
{{ $transfers->links() }}
@endsection
