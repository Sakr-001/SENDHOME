@extends('layouts.demo')

@section('body')
<h1>Admin dashboard</h1>
<ul><li>Users: {{ $users }}</li><li>Transfers: {{ $transfers }}</li>
<li>Volume: {{ \App\Services\FeeCalculator::format($volumeCents) }} USD</li>
<li>Platform earnings: {{ \App\Services\FeeCalculator::format($earnings) }} EGP</li></ul>
@endsection
