<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Reference</th><th>Recipient</th><th>USD</th><th>EGP to wallet</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
    @forelse ($transfers as $transfer)
        <tr>
            <td><a href="{{ route('transfers.show', $transfer) }}">{{ $transfer->reference }}</a></td>
            <td>{{ $transfer->recipient->user->name }}</td>
            <td>{{ \App\Services\FeeCalculator::format($transfer->usd_cents) }}</td>
            <td>{{ \App\Services\FeeCalculator::format($transfer->egp_net) }}</td>
            <td>@include('partials.status', ['status' => $transfer->status])</td>
            <td>{{ $transfer->created_at->format('d M Y') }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No transactions yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
