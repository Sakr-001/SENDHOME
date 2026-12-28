@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="mb-0">Welcome, {{ auth()->user()->name }}</h1>
    <a class="btn btn-primary btn-lg" href="{{ route('sender.transfers.create') }}">Send money</a>
</div>
<div class="row g-3 mb-4"><div class="col-md-4">
    @include('partials.stat', ['label' => 'Total sent', 'value' => \App\Services\FeeCalculator::format($totalCents).' USD'])
</div></div>
<h2 class="h5">Latest transactions</h2>
@include('transfers._table')
@endsection
