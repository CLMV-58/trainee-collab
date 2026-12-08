<?php

namespace App\Laravel\Controllers\Api\User;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Requests\Api\User\LoginRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\TransformerManager;
use App\Laravel\Transformers\UserTransformer;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ResponseGenerator;

    private string $guard = 'api';

    private TransformerManager $transformer;

    public function __construct()
    {
        $this->transformer = new TransformerManager;
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $credentials['email'] = strtolower($credentials['email']);
        $token = Auth::guard($this->guard)->attempt($credentials);

        if (! $token) {
            return response()->json($this->api_response([
                'status' => false,
                'status_code' => 'INVALID_CREDENTIALS',
                'msg' => 'Invalid account credentials.',
            ]), 401);
        }

        $user = Auth::guard($this->guard)->user();

        return response()->json($this->api_response([
            'status' => true,
            'status_code' => 'LOGIN_SUCCESS',
            'msg' => "Hi {$user->name}!",
            'token' => $token,
            'token_type' => 'Bearer',
            'data' => $this->transformer->transform($user, new UserTransformer, 'item'),
        ]));
    }

    public function logout(PageRequest $request)
    {
        Auth::guard($this->guard)->logout(true);

        return response()->json($this->api_response([
            'status' => true,
            'status_code' => 'LOGOUT_SUCCESS',
            'msg' => 'Session closed.',
        ]));
    }

    public function refresh_token(PageRequest $request)
    {
        $token = Auth::guard($this->guard)->refresh();

        return response()->json($this->api_response([
            'status' => true,
            'status_code' => 'ACCESS_TOKEN_UPDATED',
            'msg' => 'New access token assigned.',
            'token' => $token,
            'token_type' => 'Bearer',
        ]));
    }

    public function check_login(PageRequest $request)
    {
        $user = Auth::guard($this->guard)->user();

        return response()->json($this->api_response([
            'status' => true,
            'status_code' => 'LOGIN_SUCCESS',
            'msg' => "Welcome {$user->name}!",
            'data' => $this->transformer->transform($user, new UserTransformer, 'item'),
        ]));
    }
}
