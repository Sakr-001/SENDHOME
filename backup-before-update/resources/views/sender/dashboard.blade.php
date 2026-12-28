@extends('layouts.demo')

@section('body')
<h1>Sender dashboard</h1>
<p>Total sent: {{ \App\Services\FeeCalculator::format($totalCents) }} USD</p>
<a class="btn btn-primary mb-3" href="{{ route("sender.transfers.create") }}">New transfer</a>
@include("transfers._table")
@endsection
