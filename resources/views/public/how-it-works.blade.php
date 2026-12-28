@extends('layouts.app')
@section('title', 'How it works')

@section('content')
<h1>How it works</h1>
<ol class="list-group list-group-numbered mb-4">
    <li class="list-group-item">The sender adds a recipient and creates a transfer.</li>
    <li class="list-group-item">He simulates the dollar payment.</li>
    <li class="list-group-item">A cashier finds the request and accepts it.</li>
    <li class="list-group-item">The cashier sends the pounds (simulated) and records a reference.</li>
    <li class="list-group-item">The recipient confirms she received it.</li>
</ol>
<div class="alert alert-info">Running this with real money would need licensing from the Central Bank of Egypt.</div>
@endsection
