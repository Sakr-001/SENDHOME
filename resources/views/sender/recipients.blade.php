@extends('layouts.demo')

@section('body')
<h1>Recipients</h1>
<a class="btn btn-primary mb-3" href="{{ route("sender.recipients.create") }}">Add recipient</a>
<table class="table">
@foreach ($recipients as $recipient)
    <tr><td>{{ $recipient->user->name }}</td><td>{{ $recipient->wallet_type }}</td><td>{{ $recipient->wallet_number }}</td>
    <td><a href="{{ route("sender.recipients.edit", $recipient) }}">Edit</a>
    <form method="POST" action="{{ route("sender.recipients.destroy", $recipient) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method("DELETE")<button class="btn btn-link text-danger">Delete</button></form></td></tr>
@endforeach
</table>
@endsection
