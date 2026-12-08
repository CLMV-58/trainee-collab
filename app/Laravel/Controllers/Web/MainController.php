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
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Home Page';
        $this->data['home'] = CMS::home();

        $filter = strtolower(trim((string) $request->query('filter', 'latest')));
        if (! in_array($filter, ['latest', 'featured'], true)) {
            $filter = 'latest';
        }

        $articles = collect($this->visible_articles())
            ->sortByDesc(fn(array $article) => $article['published_at'] ?? '')
            ->values();

        $this->data['has_featured_articles'] = $articles->contains(
            fn(array $article) => ! empty($article['is_featured'])
        );
        $this->data['articles'] = $articles->values()->all();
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
        DB::beginTransaction();

        try {
            $message = new ContactMessage();
            $message->name = strtoupper(strip_tags($request->input('name')));
            $message->email = strtolower(trim($request->input('email')));
            $message->subject = $request->filled('subject') ? strip_tags($request->input('subject')) : null;
            $message->content = strip_tags($request->input('content'));
            $message->save();

            DB::commit();

            session()->flash('notification-status', 'success');
            session()->flash('notification-msg', 'Your message has been sent! We will get back to you soon.');
            return redirect()->route('web.contact');
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Unable to send your message right now. Please try again later.');
            return redirect()->back()->withInput();
        }
    }

    public function article(PageRequest $request, $id = null)
    {
        $this->data['page_title'] = 'Article Page';

        if (preg_match('/^user-(\d+)$/D', (string) $id, $matches) === 1) {
            $article = Article::with('user')
                ->where('status', 'active')
                ->whereKey((int) $matches[1])
                ->first();

            if (! $article) {
                abort(404);
            }

            $this->data['article'] = $this->format_user_article($article, $article->user->name ?? 'Unknown Author');
        } else {
            abort(404);
        }

        return view('web.article', $this->data);
    }

    public function articles(PageRequest $request)
    {
        $this->data['page_title'] = 'Articles Page';

        $search = trim((string) $request->query('search', ''));
        $filter = strtolower(trim((string) $request->query('filter', 'all')));
        if (! in_array($filter, ['all', 'featured', 'recent'], true)) {
            $filter = 'all';
        }

        $this->data['articles'] = Article::with('user')
            ->where('status', 'active')
            ->when($filter === 'featured', fn($q) => $q->where('is_featured', true))
            ->when($search !== '', function ($q) use ($search) {
                $term = '%' . addcslashes($search, '\\%_') . '%';

                $q->where(function ($q) use ($term) {
                    $q->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', $term));
                });
            })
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

    private function visible_articles(): array
    {
        return Article::with('user')
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->limit(12)
            ->get()
            ->map(fn(Article $article) => $this->format_user_article($article, $article->user->name ?? 'Unknown Author'))
            ->all();
    }

    private function format_user_article(Article $article, string $author): array
    {
        $description = (string) ($article->description ?? '');
        $image = 'assets/images/home1.svg';

        if ($article->filename && $article->getRawOriginal('directory')) {
            $directory = (string) $article->directory;

            if (($article->source ?? 'file') === 'file') {
                $localPath = parse_url($directory, PHP_URL_PATH);
                if (is_string($localPath) && $localPath !== '') {
                    $directory = $localPath;
                }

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
