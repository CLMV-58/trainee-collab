<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Requests\PageRequest;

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

    public function authenticate(PageRequest $request)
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
        session()->flash('notification-msg', "Invalid credentials. Please try again.");
        return redirect()->back()->withInput($request->only('email'));
    }
}
