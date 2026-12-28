@extends('layouts.app')
@section('title', 'All transactions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">All transactions</h1>
    <a class="btn btn-outline-success" href="{{ route('admin.transfers.export', request()->only('search', 'status')) }}">Download CSV</a>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6"><input name="search" class="form-control" placeholder="Reference, sender or recipient" value="{{ request('search') }}"></div>
    <div class="col-md-4"><select name="status" class="form-select" aria-label="Status">
        <option value="">All statuses</option>
        @foreach (\App\Models\Transfer::LABELS as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach
    </select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
</form>
<div class="table-responsive"><table class="table table-hover align-middle small">
    <thead><tr><th>Reference</th><th>Date</th><th>Sender</th><th>Recipient</th><th>Cashier</th><th>USD</th><th>EGP net</th><th>Fees</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($transfers as $t)
        <tr>
            <td>{{ $t->reference }}</td><td>{{ $t->created_at->format('d M Y H:i') }}</td>
            <td>{{ $t->sender->name }}</td><td>{{ $t->recipient->user->name }}</td><td>{{ $t->cashier?->user->name ?? '-' }}</td>
            <td>{{ \App\Services\FeeCalculator::format($t->usd_cents) }}</td>
            <td>{{ \App\Services\FeeCalculator::format($t->egp_net) }}</td>
            <td>{{ \App\Services\FeeCalculator::format($t->platform_fee + $t->cashier_fee) }}</td>
            <td>@include('partials.status', ['status' => $t->status])</td>
            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('transfers.show', $t) }}">Details</a></td>
        </tr>
    @empty
        <tr><td colspan="10" class="text-center text-muted py-4">Nothing found.</td></tr>
    @endforelse
    </tbody>
</table></div>
{{ $transfers->links() }}
@endsection
