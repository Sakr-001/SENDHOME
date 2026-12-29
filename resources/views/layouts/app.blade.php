<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') | SendHome demo</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script>try { document.documentElement.dataset.bsTheme = localStorage.getItem('theme') || 'light'; } catch (e) {}</script>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Space+Grotesk:wght@500;700&display=swap">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/demo.css') }}?v=3">
    <script src="{{ asset('js/demo.js') }}?v=3" defer></script>
</head>
<body class="d-flex flex-column min-vh-100">
<canvas id="bg" aria-hidden="true"></canvas>
<nav class="navbar navbar-expand-lg navbar-dark brand-bar sticky-top site-nav">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}"><img src="{{ asset('favicon.svg') }}" alt="" width="32" height="32" class="logo">SendHome</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @auth
                    @php
                        $links = [
                            'sender' => ['Dashboard' => 'sender.dashboard', 'Send money' => 'sender.transfers.create', 'Transactions' => 'sender.transfers.index', 'Recipients' => 'sender.recipients.index'],
                            'recipient' => ['My money' => 'recipient.dashboard'],
                            'cashier' => ['Dashboard' => 'cashier.dashboard', 'Find senders' => 'cashier.requests', 'Transactions' => 'cashier.history'],
                            'admin' => ['Dashboard' => 'admin.dashboard', 'Transactions' => 'admin.transfers.index', 'Users' => 'admin.users.index', 'Cashiers' => 'admin.cashiers.index', 'Rates and fees' => 'admin.settings.edit'],
                        ];
                        $icons = ['sender.dashboard' => 'home', 'sender.transfers.create' => 'send', 'sender.transfers.index' => 'list', 'sender.recipients.index' => 'users', 'recipient.dashboard' => 'wallet', 'cashier.dashboard' => 'home', 'cashier.requests' => 'search', 'cashier.history' => 'list', 'admin.dashboard' => 'chart', 'admin.transfers.index' => 'list', 'admin.users.index' => 'users', 'admin.cashiers.index' => 'cash', 'admin.settings.edit' => 'sliders'];
                    @endphp
                    @foreach ($links[auth()->user()->role] as $label => $name)
                        <li class="nav-item"><a class="nav-link @if (request()->routeIs($name)) active @endif" href="{{ route($name) }}">@include('partials.icon', ['name' => $icons[$name]]) {{ $label }}</a></li>
                    @endforeach
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('how') }}">How it works</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-1">
                <li class="nav-item"><button type="button" class="btn btn-sm btn-outline-light my-1" data-theme-toggle aria-label="Switch light or dark mode">@include('partials.icon', ['name' => 'moon'])</button></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }} ({{ auth()->user()->role }})</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light mt-1">Log out</button></form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-light mt-1" href="{{ route('register') }}">Register as sender</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>

<footer class="site-footer mt-4 py-4 small">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span class="d-flex align-items-center gap-2"><img src="{{ asset('favicon.svg') }}" alt="" width="20" height="20"><strong>SendHome</strong></span>
        
        <a href="{{ route('how') }}">How it works</a>
    </div>
</footer>
</body>
</html>
