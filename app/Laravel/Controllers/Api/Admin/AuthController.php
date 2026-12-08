<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Admin;
use App\Laravel\Requests\Api\Admin\AdminAccountCreateRequest;
use App\Laravel\Requests\Api\Admin\PasswordUpdateRequest;
use App\Laravel\Requests\Api\Auth\LoginRequest;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private string $guard = 'admin-api';

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $credentials['email'] = strtolower($credentials['email']);
        $token = Auth::guard($this->guard)->attempt($credentials);

        if (! $token) {
            return response()->json([
                'status' => false,
                'status_code' => 'INVALID_CREDENTIALS',
                'msg' => 'Invalid administrator credentials.',
            ], 401);
        }

        return $this->token_response($token, Auth::guard($this->guard)->user(), 'ADMIN_LOGIN_SUCCESS', 'Successfully logged in.');
    }

    public function logout(PageRequest $request)
    {
        Auth::guard($this->guard)->logout(true);

        return response()->json([
            'status' => true,
            'status_code' => 'ADMIN_LOGOUT_SUCCESS',
            'msg' => 'Session closed.',
        ]);
    }

    public function refresh_token(PageRequest $request)
    {
        $token = Auth::guard($this->guard)->refresh();

        return $this->token_response($token, Auth::guard($this->guard)->user(), 'ADMIN_TOKEN_REFRESHED', 'New access token assigned.');
    }

    public function check_login(PageRequest $request)
    {
        return response()->json([
            'status' => true,
            'status_code' => 'ADMIN_LOGIN_SUCCESS',
            'msg' => 'Administrator session is valid.',
            'data' => Auth::guard($this->guard)->user(),
        ]);
    }

    public function register(AdminAccountCreateRequest $request)
    {
        $data = $request->validated();

        $admin = new Admin;
        $admin->name = strtoupper($data['name']);
        $admin->email = strtolower($data['email']);
        $admin->password = Hash::make($data['password']);
        $admin->save();

        return response()->json([
            'status' => true,
            'status_code' => 'ADMIN_REGISTERED',
            'msg' => 'Administrator account successfully created.',
            'data' => $admin,
        ], 201);
    }

    public function update_own_password(PasswordUpdateRequest $request)
    {
        $data = $request->validated();
        $admin = Auth::guard($this->guard)->user();

        if (! Hash::check($data['current_password'], $admin->password)) {
            return response()->json([
                'status' => false,
                'status_code' => 'INVALID_PASSWORD',
                'msg' => 'The current password you provided is incorrect.',
            ], 422);
        }

        $admin->password = Hash::make($data['password']);
        $admin->save();

        return response()->json([
            'status' => true,
            'status_code' => 'PASSWORD_UPDATED',
            'msg' => 'Password successfully updated.',
        ]);
    }

    private function token_response(string $token, ?Admin $admin, string $status_code, string $message)
    {
        return response()->json([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'token' => $token,
            'token_type' => 'Bearer',
            'data' => $admin,
        ]);
    }
}
