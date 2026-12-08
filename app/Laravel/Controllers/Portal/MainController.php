<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $user_id = Auth::guard('user')->id();
        $articles = Article::where('user_id', $user_id);

        $this->data['page_title'] = 'Dashboard';
        $this->data['stats'] = [
            'published_articles' => (clone $articles)->count(),
            'total_articles' => (clone $articles)->count(),
            'featured_articles' => (clone $articles)->where('is_featured', true)->count(),
            'active_articles' => (clone $articles)->where('status', 'active')->where('is_featured', false)->count(),
            'inactive_articles' => (clone $articles)->where('status', '!=', 'active')->count(),
            'site_status' => 'Live',
        ];

        $this->data['recent_articles'] = Article::where('user_id', $user_id)
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get()
            ->map(function (Article $article) {
                $image = 'assets/images/home1.svg';

                if ($article->filename && $article->getRawOriginal('directory')) {
                    $image = rtrim((string) $article->directory, '/') . '/thumbnails/' . $article->filename;
                }

                return [
                    'title' => $article->name ?: 'Untitled article',
                    'image' => $image,
                    'uploaded_at' => $article->updated_at?->format('M j, Y') ?? '',
                    'url' => route('web.article', 'user-' . $article->id),
                    'status' => $article->status ?? 'active',
                    'is_featured' => (bool) $article->is_featured,
                ];
            });

        return view('portal.dashboard', $this->data);
    }
}
