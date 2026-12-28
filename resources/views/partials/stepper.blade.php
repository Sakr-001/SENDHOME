@php
    $steps = ['created' => ['Created', 'list'], 'usd_received' => ['Paid', 'cash'], 'assigned' => ['Accepted', 'users'], 'sent' => ['Sent', 'send'], 'completed' => ['Received', 'check']];
    $current = array_search($status, array_keys($steps), true);
@endphp
@if ($current === false)
    <div class="alert alert-danger">This transfer was cancelled.</div>
@else
    <ol class="stepper">
        @foreach (array_values($steps) as [$label, $icon])
            <li class="{{ $loop->index <= $current ? 'done' : '' }} {{ $loop->index === $current && ! $loop->last ? 'now' : '' }}">
                <span class="dot">@include('partials.icon', ['name' => $icon])</span><span>{{ $label }}</span>
            </li>
        @endforeach
    </ol>
@endif
