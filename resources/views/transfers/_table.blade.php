<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Reference</th><th>Recipient</th><th>USD</th><th>EGP to wallet</th><th>Status</th></tr></thead>
    <tbody>
    @forelse ($transfers as $transfer)
        <tr>
            <td><a href="{{ route('transfers.show', $transfer) }}">{{ $transfer->reference }}</a></td>
            <td>{{ $transfer->recipient->user->name }}</td>
            <td>{{ \App\Services\FeeCalculator::format($transfer->usd_cents) }}</td>
            <td>{{ \App\Services\FeeCalculator::format($transfer->egp_net) }}</td>
            <td><span class="badge bg-secondary">{{ $transfer->status }}</span></td>
        </tr>
    @empty
        <tr><td colspan="5">No transfers yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
