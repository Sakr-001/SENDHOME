@extends('layouts.demo')

@section('body')
<h1>{{ $title }}</h1>
@if ($filter)
<form method="GET" class="d-flex gap-2 mb-3">
    <select name="status" class="form-select w-auto">
        <option value="">All statuses</option>
        @foreach (["created","usd_received","assigned","sent","completed","cancelled"] as $status)
            <option value="{{ $status }}" @selected(request("status") === $status)>{{ $status }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>
@endif
@include("transfers._table")
{{ $transfers->links() }}
@endsection
