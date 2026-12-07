<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\Api\Admin\AdminAccountCreateRequest;
use App\Laravel\Requests\Api\Admin\AdminAccountUpdateRequest;
use App\Laravel\Requests\Api\PaginationRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    use ResponseGenerator;

    private TransformerManager $transformer;

    public function __construct()
    {
        $this->transformer = new TransformerManager;
    }

    public function index(PaginationRequest $request)
    {
        $admins = Admin::query()->orderByDesc('created_at')->paginate($request->integer('per_page', 10));

        return $this->collection_response($admins, 'ADMIN_LIST', 'Administrator accounts retrieved.');
    }

    public function store(AdminAccountCreateRequest $request)
    {
        $data = $request->validated();

        $admin = DB::transaction(function () use ($data) {
            $admin = new Admin;
            $admin->name = strtoupper($data['name']);
            $admin->email = strtolower($data['email']);
            $admin->password = Hash::make($data['password']);
            $admin->save();

            return $admin;
        });

        return $this->item_response($admin, 'ADMIN_CREATED', 'Administrator account created.', 201);
    }

    public function show(PageRequest $request, int $id)
    {
        return $this->item_response(Admin::findOrFail($id), 'ADMIN_DETAIL', 'Administrator account retrieved.');
    }

    public function update(AdminAccountUpdateRequest $request, int $id)
    {
        $admin = Admin::findOrFail($id);
        $data = $request->validated();

        if (isset($data['name'])) {
            $admin->name = strtoupper($data['name']);
        }

        if (isset($data['email'])) {
            $admin->email = strtolower($data['email']);
        }

        if (! empty($data['password'])) {
            $admin->password = Hash::make($data['password']);
        }

        $admin->save();

        return $this->item_response($admin, 'ADMIN_UPDATED', 'Administrator account updated.');
    }

    public function destroy(PageRequest $request, int $id)
    {
        if ((int) $request->user('admin_api')?->getKey() === $id) {
            return response()->json([
                'status' => false,
                'status_code' => 'ADMIN_DELETE_FORBIDDEN',
                'msg' => 'You cannot delete the administrator account currently in use.',
            ], 422);
        }

        Admin::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'status_code' => 'ADMIN_DELETED',
            'msg' => 'Administrator account moved to the deleted list.',
        ]);
    }

    public function deleted(PaginationRequest $request)
    {
        $admins = Admin::onlyTrashed()->orderByDesc('deleted_at')->paginate($request->integer('per_page', 10));

        return $this->collection_response($admins, 'ADMIN_DELETED_LIST', 'Deleted administrator accounts retrieved.');
    }

    public function restore(PageRequest $request, int $id)
    {
        $admin = Admin::onlyTrashed()->findOrFail($id);
        $admin->restore();

        return $this->item_response($admin, 'ADMIN_RESTORED', 'Administrator account restored.');
    }

    public function toggle_article_status(PageRequest $request, int $id)
    {
        $article = Article::findOrFail($id);
        $article->status = $article->status === 'active' ? 'inactive' : 'active';
        $article->save();
        $article->load('user');

        return response()->json([
            'status' => true,
            'status_code' => 'ARTICLE_STATUS_UPDATED',
            'msg' => 'Article status updated to '.ucfirst($article->status).'.',
            'data' => $this->transformer->transform($article, new ArticleTransformer, 'item'),
        ]);
    }

    public function contact_messages(PaginationRequest $request)
    {
        $messages = ContactMessage::query()
            ->orderByDesc('created_at')
            ->paginate($request->integer('per_page', 10));

        return $this->collection_response($messages, 'CONTACT_MESSAGES_LIST', 'Contact messages retrieved.');
    }

    private function collection_response($paginator, string $status_code, string $message)
    {
        return response()->json(array_merge([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'data' => $paginator->items(),
        ], $this->response_pagination($paginator)));
    }

    private function item_response(Model $record, string $status_code, string $message, int $http_status = 200)
    {
        return response()->json([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'data' => $record,
        ], $http_status);
    }
}
