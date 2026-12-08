<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\CMS;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Web\ContactMessageRequest;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Home Page';
        $this->data['home'] = CMS::home();

        $filter = strtolower(trim((string) $request->query('filter', 'latest')));
        $filter = in_array($filter, ['latest', 'featured'], true) ? $filter : 'latest';

        $articles_query = Article::with('user')
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(12);

        if ($filter === 'featured') {
            $articles_query->where('is_featured', true);
        }

        $articles = $articles_query
            ->get()
            ->map(fn(Article $article) => $this->format_user_article($article, $article->user->name ?? 'Unknown Author'))
            ->values();

        $this->data['has_featured_articles'] = $articles->contains(fn(array $article) => !empty($article['is_featured']));
        $this->data['articles'] = $articles->all();
        $this->data['article_filter'] = $filter;

        return view('web.home', $this->data);
    }

    public function about(PageRequest $request)
    {
        $this->data['page_title'] = 'About Page';
        $this->data['about'] = CMS::about();

        return view('web.about', $this->data);
    }

    public function contact(PageRequest $request)
    {
        $this->data['page_title'] = 'Contact Page';
        $this->data['contact'] = CMS::contact();

        return view('web.contact', $this->data);
    }

    public function submit_contact(ContactMessageRequest $request)
    {
        $message = new ContactMessage();
        $message->name = strip_tags($request->validated('name'));
        $message->email = strtolower(trim($request->validated('email')));
        $message->subject = $request->filled('subject') ? strip_tags($request->validated('subject')) : null;
        $message->content = strip_tags($request->validated('content'));
        $message->save();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Your message has been sent! We will get back to you soon.');

        return redirect()->route('web.contact');
    }

    public function article(PageRequest $request,  $id = null)
    {
        $this->data['page_title'] = 'Article Page';

        $article = Article::with('user')
            ->where('status', 'active')
            ->findOrFail($id);

        $this->data['article'] = $this->format_user_article($article, $article->user->name ?? 'Unknown Author');

        return view('web.article', $this->data);
    }

    public function articles(PageRequest $request)
    {
        $this->data['page_title'] = 'Articles Page';

        $search = trim((string) $request->query('search', ''));
        $filter = strtolower(trim((string) $request->query('filter', 'all')));
        $filter = in_array($filter, ['all', 'featured', 'recent'], true) ? $filter : 'all';

        $query = Article::with('user')
            ->where('status', 'active');

        if ($filter === 'featured') {
            $query->where('is_featured', true);
        } elseif ($filter === 'recent') {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        if ($search !== '') {
            $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';

            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', $term));
            });
        }

        $this->data['articles'] = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString()
            ->through(fn(Article $article) => $this->format_user_article(
                $article,
                $article->user->name ?? 'Unknown Author'
            ));

        $this->data['search'] = $search;
        $this->data['filter'] = $filter;

        return view('web.articles', $this->data);
    }

    private function format_user_article(Article $article, string $author): array
    {
        $description = (string) ($article->description ?? '');
        $image = 'assets/images/home1.svg';

        if ($article->filename && $article->directory) {
            $directory = (string) $article->directory;

            if (filter_var($directory, FILTER_VALIDATE_URL)) {
                $parsedUrl = parse_url($directory);
                if (isset($parsedUrl['path']) && $parsedUrl['path'] !== '') {
                    $directory = $parsedUrl['path'];
                }
            }

            if (!filter_var($directory, FILTER_VALIDATE_URL)) {
                $directory = '/' . ltrim($directory, '/');
            }

            $image = rtrim($directory, '/') . '/resized/' . $article->filename;
        }

        return [
            'id' => $article->id,
            'route_id' => 'user-' . $article->id,
            'title' => $article->name ?: 'Untitled article',
            'summary' => trim(strip_tags($description)),
            'content' => $description,
            'image' => $image,
            'author' => $author,
            'published_at' => $article->created_at?->format('Y-m-d') ?? '',
            'is_featured' => (bool) $article->is_featured,
        ];
    }
}
