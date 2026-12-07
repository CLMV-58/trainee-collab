<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\LoginRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Str;
use App\Laravel\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Laravel\Requests\Portal\UserAccountRequest;

class AuthenticationController extends Controller
{
    public function __construct() {}

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = "Login Page";
        return view('portal.auth.login', $this->data);
    }

    public function logout(PageRequest $request)
    {
        Auth('user')->logout();
        $request->session()->regenerateToken();

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "You have been signed out.");
        return redirect()->route('portal.auth.login');
    }

    public function authenticate(LoginRequest $request)
    {
        $credentials = [
            'email' => strtolower($request->input('email')),
            'password' => $request->input('password'),
        ];

        if (Auth('user')->attempt($credentials)) {
            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Successfully logged in. Welcome back!");
            return redirect()->route('portal.dashboard');
        }

        session()->flash('notification-status', "failed");
        session()->flash('notification-msg', "Invalid email or password.");
        return redirect()->back()
            ->withErrors(['password' => 'Invalid email or password.'])
            ->withInput($request->only('email'));
    }
}
