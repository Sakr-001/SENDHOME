@extends('layouts.demo')

@section('body')
<h1>Users</h1>
<form method="GET" class="mb-3"><input name="search" class="form-control" placeholder="Search name or email" value="{{ request("search") }}"></form>
<table class="table">
@foreach ($users as $user)
    <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td>{{ $user->is_active ? "Active" : "Blocked" }}</td>
    <td>@unless ($user->is(auth()->user()))<form method="POST" action="{{ route("admin.users.toggle", $user) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $user->is_active ? "Block" : "Activate" }}</button></form>@endunless</td></tr>
@endforeach
</table>
{{ $users->links() }}
@endsection
