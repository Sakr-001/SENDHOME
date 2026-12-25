@extends('layouts.demo')

@section('body')
<h1>Cashier dashboard</h1>
<p>Balance: {{ \App\Services\FeeCalculator::format($cashier->balance) }} EGP. Earned today: {{ \App\Services\FeeCalculator::format($earnedToday) }} EGP.</p>
<h2 class="h5">Waiting requests</h2>
@include("transfers._table")
@endsection
