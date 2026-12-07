<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Requests\LoginRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    public function __construct() {}

    public function login(PageRequest $request)
    {
        $this->data['page_title'] = "Login Page";
        return view('backoffice.auth.login', $this->data);
    }

    public function logout(PageRequest $request)
    {
        Auth('admin')->logout();
        $request->session()->regenerateToken();

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "You have been signed out.");
        return redirect()->route('backoffice.auth.login');
    }

    public function authenticate(LoginRequest $request)
    {
        $credentials = [
            'email' => strtolower($request->input('email')),
            'password' => $request->input('password'),
        ];

        if (Auth('admin')->attempt($credentials)) {
            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Successfully logged in. Welcome back!");
            return redirect()->route('backoffice.dashboard');
        }

        session()->flash('notification-status', "failed");
        session()->flash('notification-msg', "Invalid email or password.");
        return redirect()->back()
            ->withErrors(['password' => 'Invalid email or password.'])
            ->withInput($request->only('email'));
    }

}
