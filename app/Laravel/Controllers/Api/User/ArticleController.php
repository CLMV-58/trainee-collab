<?php

namespace App\Laravel\Controllers\Api\User;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\Api\PaginationRequest;
use App\Laravel\Requests\Api\User\ArticleRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    use ResponseGenerator;

    private TransformerManager $transformer;

    public function __construct()
    {
        $this->transformer = new TransformerManager;
    }

    public function index(PaginationRequest $request)
    {
        $articles = Article::with('user')
            ->where('user_id', Auth::guard('api')->id())
            ->orderByDesc('updated_at')
            ->paginate(max(1, min($request->integer('per_page', 10), 100)));

        return $this->collection_response($articles, 'ARTICLE_LIST', 'Articles retrieved.');
    }

    public function store(ArticleRequest $request)
    {
        $article = DB::transaction(function () use ($request) {
            $article = new Article;
            $article->user_id = Auth::guard('api')->id();
            $article->name = strtoupper($request->input('name'));
            $article->description = $request->input('description');
            $this->set_article_image($article, $request);
            $article->save();

            return $article;
        });
        $article->load('user');

        return $this->item_response($article, 'ARTICLE_CREATED', 'Article was successfully created.', 201);
    }

    public function show(PageRequest $request, ?int $id = null)
    {
        abort_unless($id, 404);

        $article = Article::with('user')
            ->where('user_id', Auth::guard('api')->id())
            ->find($id);

        if (! $article) {
            return response()->json($this->api_response([
                'status' => false,
                'status_code' => 'ARTICLE_NOT_FOUND',
                'msg' => 'Article not found.',
            ]), 404);
        }

        return $this->item_response($article, 'ARTICLE_DETAIL', 'Article retrieved.');
    }

    public function update(ArticleRequest $request, ?int $id = null)
    {
        abort_unless($id, 404);

        $article = Article::where('user_id', Auth::guard('api')->id())->findOrFail($id);

        DB::transaction(function () use ($article, $request) {
            $article->name = strtoupper($request->input('name'));
            $article->description = $request->input('description');
            $this->set_article_image($article, $request);
            $article->save();
        });
        $article->load('user');

        return $this->item_response($article, 'ARTICLE_UPDATED', 'Article was successfully updated.');
    }

    public function destroy(PageRequest $request, ?int $id = null)
    {
        abort_unless($id, 404);

        Article::where('user_id', Auth::guard('api')->id())->findOrFail($id)->delete();

        return response()->json($this->api_response([
            'status' => true,
            'status_code' => 'ARTICLE_DELETED',
            'msg' => 'Article moved to the deleted list.',
        ]));
    }

    public function deleted(PaginationRequest $request)
    {
        $articles = Article::onlyTrashed()
            ->with('user')
            ->where('user_id', Auth::guard('api')->id())
            ->orderByDesc('deleted_at')
            ->paginate(max(1, min($request->integer('per_page', 10), 100)));

        return $this->collection_response($articles, 'ARTICLE_DELETED_LIST', 'Deleted articles retrieved.');
    }

    public function restore(PageRequest $request, int $id)
    {
        $article = Article::onlyTrashed()
            ->where('user_id', Auth::guard('api')->id())
            ->findOrFail($id);
        $article->restore();
        $article->load('user');

        return $this->item_response($article, 'ARTICLE_RESTORED', 'Article restored.');
    }

    private function set_article_image(Article $article, FormRequest $request): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        $image = ImageUploader::upload_auto_resize($request->file('image'), 'uploads/articles/images');

        if (! isset($image['path'], $image['directory'], $image['filename'], $image['source'])) {
            throw new \RuntimeException('Article image upload did not return the expected file details.');
        }

        $article->path = $image['path'];
        $article->directory = $image['directory'];
        $article->filename = $image['filename'];
        $article->source = $image['source'];
    }

    private function collection_response($paginator, string $status_code, string $message)
    {
        return response()->json($this->api_response(array_merge([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'data' => $this->transformer->transform($paginator, new ArticleTransformer, 'collection'),
        ], $this->response_pagination($paginator))));
    }

    private function item_response(Article $article, string $status_code, string $message, int $http_status = 200)
    {
        return response()->json($this->api_response([
            'status' => true,
            'status_code' => $status_code,
            'msg' => $message,
            'data' => $this->transformer->transform($article, new ArticleTransformer, 'item'),
        ]), $http_status);
    }
}
