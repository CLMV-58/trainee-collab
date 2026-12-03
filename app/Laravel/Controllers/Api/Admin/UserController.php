<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\User;
use App\Laravel\Requests\Api\Admin\UserAccountCreateRequest;
use App\Laravel\Requests\Api\Admin\UserAccountUpdateRequest;
use App\Laravel\Requests\Api\PaginationRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use ResponseGenerator;

    public function index(PaginationRequest $request)
    {
        $users = User::query()->orderByDesc('created_at')->paginate($request->integer('per_page', 10));

        return $this->collectionResponse($users, 'USER_LIST', 'User accounts retrieved.');
    }

    public function store(UserAccountCreateRequest $request)
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = new User;
            $user->name = strtoupper($data['name']);
            $user->email = strtolower($data['email']);
            $user->password = Hash::make($data['password']);
            $user->save();

            return $user;
        });

        return $this->itemResponse($user, 'USER_CREATED', 'User account created.', 201);
    }

    public function show(PageRequest $request, int $id)
    {
        return $this->itemResponse(User::findOrFail($id), 'USER_DETAIL', 'User account retrieved.');
    }

    public function update(UserAccountUpdateRequest $request, int $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        if (isset($data['name'])) {
            $user->name = strtoupper($data['name']);
        }
        if (isset($data['email'])) {
            $user->email = strtolower($data['email']);
        }
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return $this->itemResponse($user, 'USER_UPDATED', 'User account updated.');
    }

    public function destroy(PageRequest $request, int $id)
    {
        User::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'status_code' => 'USER_DELETED',
            'msg' => 'User account moved to the deleted list.',
        ]);
    }

    public function deleted(PaginationRequest $request)
    {
        $users = User::onlyTrashed()->orderByDesc('deleted_at')->paginate($request->integer('per_page', 10));

        return $this->collectionResponse($users, 'USER_DELETED_LIST', 'Deleted user accounts retrieved.');
    }

    public function restore(PageRequest $request, int $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return $this->itemResponse($user, 'USER_RESTORED', 'User account restored.');
    }

    private function collectionResponse($paginator, string $statusCode, string $message)
    {
        return response()->json(array_merge([
            'status' => true,
            'status_code' => $statusCode,
            'msg' => $message,
            'data' => $paginator->items(),
        ], $this->response_pagination($paginator)));
    }

    private function itemResponse(User $user, string $statusCode, string $message, int $httpStatus = 200)
    {
        return response()->json([
            'status' => true,
            'status_code' => $statusCode,
            'msg' => $message,
            'data' => $user,
        ], $httpStatus);
    }
}
