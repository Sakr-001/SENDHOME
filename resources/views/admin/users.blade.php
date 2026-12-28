@extends('layouts.app')
@section('title', 'Users')

@section('content')
<h1>Users</h1>
<form method="GET" class="input-group mb-3"><input name="search" class="form-control" placeholder="Search name or email" value="{{ request('search') }}"><button class="btn btn-outline-primary">Search</button></form>
<div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>State</th><th></th></tr></thead>
    <tbody>
    @foreach ($users as $user)
        <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td>
            <td><span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">{{ $user->is_active ? 'Active' : 'Blocked' }}</span></td>
            <td class="text-end">@unless ($user->is(auth()->user()))
                <form method="POST" action="{{ route('admin.users.toggle', $user) }}" data-confirm="Change access for this user?">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $user->is_active ? 'Block' : 'Activate' }}</button></form>
            @endunless</td></tr>
    @endforeach
    </tbody>
</table></div>
{{ $users->links() }}
@endsection
