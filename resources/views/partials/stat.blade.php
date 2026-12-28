@php
    $statIcons = ['Balance' => 'wallet', 'Total sent' => 'send', 'Fees earned today' => 'cash', 'Waiting for you to send' => 'list', 'Users' => 'users', 'Transactions' => 'list', 'Volume (USD)' => 'chart', 'Earnings (EGP)' => 'cash'];
@endphp
<div class="card stat lift h-100"><div class="card-body d-flex align-items-center gap-3">
    <span class="icon-circle">@include('partials.icon', ['name' => $statIcons[$label] ?? 'chart'])</span>
    <div>
        <div class="text-body-secondary small">{{ $label }}</div>
        <div class="stat-value" data-count>{{ $value }}</div>
    </div>
</div></div>
