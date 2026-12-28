@extends('layouts.app')
@section('title', 'Admin')

@section('content')
<h1>Admin dashboard</h1>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">@include('partials.stat', ['label' => 'Users', 'value' => $users])</div>
    <div class="col-6 col-lg-3">@include('partials.stat', ['label' => 'Transactions', 'value' => $total])</div>
    <div class="col-6 col-lg-3">@include('partials.stat', ['label' => 'Volume (USD)', 'value' => \App\Services\FeeCalculator::format($volumeCents)])</div>
    <div class="col-6 col-lg-3">@include('partials.stat', ['label' => 'Earnings (EGP)', 'value' => \App\Services\FeeCalculator::format($earnings)])</div>
</div>
<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach (\App\Models\Transfer::LABELS as $value => $label)
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.transfers.index', ['status' => $value]) }}">{{ $label }}: {{ $byStatus[$value] ?? 0 }}</a>
    @endforeach
</div>
<h2 class="h5">Latest transactions</h2>
@include('transfers._table')
@endsection
