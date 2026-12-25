<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->query('search'), fn ($query, $search) => $query
            ->where(fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%")))
            ->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.users', ['users' => $users]);
    }

    public function toggle(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'You cannot block yourself.');

        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('success', 'User updated.');
    }
}
