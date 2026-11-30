<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Models\Article;
use App\Laravel\Models\CMS;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;

class PublicController extends Controller
{
    use ResponseGenerator;

    protected $response = [];
    protected $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
    }

    public function cms(PageRequest $request, $page)
    {
        $record = match (strtolower((string) $page)) {
            'home' => CMS::home(),
            'about' => CMS::about(),
            'contact' => CMS::contact(),
            default => null,
        };

        if (! $record && ! in_array(strtolower((string) $page), ['home', 'about', 'contact'], true)) {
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
        ], 200);
    }

    public function articles(PageRequest $request)
    {
        $filter = strtolower((string) $request->query('filter', 'all'));
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);

        $query = Article::with('user')->where('status', 'active');

        if ($filter === 'featured') {
            $query->where('is_featured', true);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $articles = $query->orderByDesc('created_at')->paginate($perPage);

        $this->response = array_merge([
            'status' => true,
            'status_code' => 'PUBLIC_ARTICLE_LIST',
            'msg' => 'Active articles retrieved.',
            'data' => $this->transformer->transform($articles, new ArticleTransformer(), 'collection'),
        ], $this->response_pagination($articles));

        return response()->json($this->response, 200);
    }

    public function showArticle(PageRequest $request, $id)
    {
        $article = Article::with('user')
            ->where('status', 'active')
            ->whereKey($id)
            ->first();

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
            'data' => $this->transformer->transform($article, new ArticleTransformer(), 'item'),
        ], 200);
    }

    public function submitContact(PageRequest $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string|min:5|max:5000',
        ]);

        $message = new ContactMessage();
        $message->name = strip_tags($request->input('name'));
        $message->email = strtolower(trim($request->input('email')));
        $message->subject = $request->filled('subject') ? strip_tags($request->input('subject')) : null;
        $message->content = strip_tags($request->input('content'));
        $message->save();

        return response()->json([
            'status' => true,
            'status_code' => 'CONTACT_MESSAGE_SENT',
            'msg' => 'Your message has been sent.',
            'data' => $message,
        ], 201);
    }
}
