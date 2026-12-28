@extends('layouts.app')
@section('title', 'Recipients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Recipients</h1>
    <a class="btn btn-primary" href="{{ route('sender.recipients.create') }}">Add recipient</a>
</div>
<div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>Name</th><th>Wallet</th><th>Number</th><th></th></tr></thead>
    <tbody>
    @forelse ($recipients as $recipient)
        <tr>
            <td>{{ $recipient->user->name }}</td>
            <td>{{ $recipient->wallet_type === 'instapay' ? 'InstaPay' : 'Vodafone Cash' }}</td>
            <td>{{ $recipient->wallet_number }}</td>
            <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('sender.recipients.edit', $recipient) }}">Edit</a>
                <form method="POST" action="{{ route('sender.recipients.destroy', $recipient) }}" class="d-inline" data-confirm="Delete this recipient?">
                    @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No recipients yet. Add one to send money.</td></tr>
    @endforelse
    </tbody>
</table></div>
@endsection
