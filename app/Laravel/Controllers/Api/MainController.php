<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Models\Article;
use App\Laravel\Models\CMS;
use App\Laravel\Requests\Api\PublicArticleListRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;

class MainController extends Controller
{
    use ResponseGenerator;

    private TransformerManager $transformer;

    public function __construct()
    {
        $this->transformer = new TransformerManager;
    }

    public function cms(PageRequest $request, string $page)
    {
        $record = match (strtolower($page)) {
            'home' => CMS::home(),
            'about' => CMS::about(),
            'contact' => CMS::contact(),
            default => null,
        };

        if (! in_array(strtolower($page), ['home', 'about', 'contact'], true)) {
            return response()->json([
                'status' => false,
                'status_code' => 'NOT_FOUND',
                'msg' => 'CMS page not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'status_code' => 'CMS_CONTENT',
            'msg' => 'CMS content retrieved.',
            'data' => $record,
        ]);
    }

    public function articles(PublicArticleListRequest $request)
    {
        $filter = strtolower((string) $request->query('filter', 'all'));
        $search = trim((string) $request->query('search', ''));
        $per_page = $request->integer('per_page', 10);
        $query = Article::with('user')->where('status', 'active');

        if ($filter === 'featured') {
            $query->where('is_featured', true);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user_query) => $user_query->where('name', 'like', "%{$search}%"));
            });
        }

        $articles = $query->orderByDesc('created_at')->paginate($per_page);

        return response()->json(array_merge([
            'status' => true,
            'status_code' => 'PUBLIC_ARTICLE_LIST',
            'msg' => 'Active articles retrieved.',
            'data' => $this->transformer->transform($articles, new ArticleTransformer, 'collection'),
        ], $this->response_pagination($articles)));
    }

    public function show_article(PageRequest $request, int $id)
    {
        $article = Article::with('user')
            ->where('status', 'active')
            ->find($id);

        if (! $article) {
            return response()->json([
                'status' => false,
                'status_code' => 'NOT_FOUND',
                'msg' => 'Article not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'status_code' => 'PUBLIC_ARTICLE_INFO',
            'msg' => 'Article retrieved.',
            'data' => $this->transformer->transform($article, new ArticleTransformer, 'item'),
        ]);
    }

}
