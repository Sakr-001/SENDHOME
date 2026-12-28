<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function validateLogin(Request $request): void
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:sender,cashier,recipient,admin'],
        ]);
    }

    /** The chosen role must match the account, and blocked users cannot log in. */
    protected function credentials(Request $request): array
    {
        return $request->only('email', 'password') + ['role' => $request->input('role'), 'is_active' => true];
    }

    protected function authenticated(Request $request, $user)
    {
        return redirect()->route($user->role.'.dashboard');
    }
}
