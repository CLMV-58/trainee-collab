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
        $this->data['page_title'] = 'Dashboard';
        $this->data['stats'] = [
            'published_articles' => Article::where('user_id', $user_id)->count(),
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
                ];
            });

        return view('portal.dashboard', $this->data);
    }
}
