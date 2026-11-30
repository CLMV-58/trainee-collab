<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    use ResponseGenerator;

    protected $guard = 'admin_api';
    protected $response = [];
    protected $response_code = 200;
    protected $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
    }

    public function login(PageRequest $request)
    {
        $credentials = [
            'email' => strtolower((string) $request->input('email')),
            'password' => (string) $request->input('password'),
        ];

        $token = Auth::guard($this->guard)->attempt($credentials);

        if (! $token) {
            $this->response = [
                'status' => false,
                'status_code' => 'INVALID_CREDENTIALS',
                'msg' => 'Invalid administrator credentials.',
            ];
            return response()->json($this->response, 401);
        }

        $this->response = [
            'status' => true,
            'status_code' => 'ADMIN_LOGIN_SUCCESS',
            'msg' => 'Successfully logged in.',
            'token' => $token,
            'data' => Auth::guard($this->guard)->user(),
        ];
        return response()->json($this->response, 200);
    }

    public function registerAdmin(PageRequest $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admin,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = new Admin();
        $admin->name = strtoupper($request->input('name'));
        $admin->email = strtolower($request->input('email'));
        $admin->password = Hash::make($request->input('password'));
        $admin->save();

        return response()->json([
            'status' => true,
            'status_code' => 'ADMIN_REGISTERED',
            'msg' => 'Administrator account successfully created.',
            'data' => $admin,
        ], 201);
    }

    public function updateOwnPassword(PageRequest $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ]);

        $admin = Auth::guard($this->guard)->user();

        if (! Hash::check($request->input('current_password'), $admin->password)) {
            return response()->json([
                'status' => false,
                'status_code' => 'INVALID_PASSWORD',
                'msg' => 'The current password you provided is incorrect.',
            ], 422);
        }

        $admin->password = Hash::make($request->input('password'));
        $admin->save();

        return response()->json([
            'status' => true,
            'status_code' => 'PASSWORD_UPDATED',
            'msg' => 'Password successfully updated.',
        ], 200);
    }

    public function createUser(PageRequest $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();
        $user->name = strtoupper($request->input('name'));
        $user->email = strtolower($request->input('email'));
        $user->password = Hash::make($request->input('password'));
        $user->save();

        return response()->json([
            'status' => true,
            'status_code' => 'USER_CREATED',
            'msg' => 'User account successfully created.',
            'data' => $user,
        ], 201);
    }

    public function toggleArticleStatus(PageRequest $request, $id)
    {
        $article = Article::findOrFail($id);
        $article->status = $article->status === 'active' ? 'inactive' : 'active';
        $article->save();

        return response()->json([
            'status' => true,
            'status_code' => 'ARTICLE_STATUS_UPDATED',
            'msg' => 'Article status updated to ' . ucfirst($article->status) . '.',
            'data' => $this->transformer->transform($article, new ArticleTransformer(), 'item'),
        ], 200);
    }

    public function contactMessages(PageRequest $request)
    {
        $messages = ContactMessage::orderByDesc('created_at')
            ->paginate($request->input('per_page', 10));

        $this->response = array_merge([
            'status' => true,
            'status_code' => 'CONTACT_MESSAGES_LIST',
            'msg' => 'Contact messages retrieved.',
            'data' => $messages->items(),
        ], $this->response_pagination($messages));

        return response()->json($this->response, 200);
    }
}
