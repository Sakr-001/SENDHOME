@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/demo.css') }}">
<script src="{{ asset('js/demo.js') }}" defer></script>
<div class="container">
    <div class="alert alert-warning py-2">Simulation: no real money</div>

    @auth
        @php
        $links = [
            'sender' => ['Dashboard' => 'sender.dashboard', 'Recipients' => 'sender.recipients.index', 'New transfer' => 'sender.transfers.create', 'History' => 'sender.transfers.index'],
            'recipient' => ['My money' => 'recipient.dashboard'],
            'cashier' => ['Requests' => 'cashier.dashboard', 'History' => 'cashier.history'],
            'admin' => ['Dashboard' => 'admin.dashboard', 'Users' => 'admin.users.index', 'Cashiers' => 'admin.cashiers.index', 'Settings' => 'admin.settings.edit', 'Transfers' => 'admin.transfers.index'],
        ];
        @endphp
        <nav class="nav nav-pills mb-3">
            @foreach ($links[auth()->user()->role] as $label => $route)
                <a class="nav-link" href="{{ route($route) }}">{{ $label }}</a>
            @endforeach
        </nav>
    @endauth

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    @yield('body')
</div>
@endsection
