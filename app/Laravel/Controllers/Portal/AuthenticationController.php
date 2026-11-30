<?php

namespace App\Laravel\Controllers\Portal;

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

    /*
    public function register(PageRequest $request)
    {
        $this->data['page_title'] = "Register Page";
        return view('portal.auth.register', $this->data);
    }

    public function store(UserAccountRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = new User();
            $user->name = strtoupper($request->input('name'));
            $user->email = strtolower($request->input('email'));
            $user->password = bcrypt($request->input('password'));
            $user->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Successfully registered. Please login to continue.");
            return redirect()->route('portal.auth.login');
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back();
        }
    }
    */
}
