<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Models\User;

class MainController extends Controller
{
    public function __construct() {}

    public function index(PageRequest $request)
    {
        $this->data['page_title'] = "Dashboard";

        $this->data['stats'] = [
            'admin_accounts' => Admin::count(),
            'user_accounts' => User::count(),
            'total_articles' => Article::count(),
            'featured_articles' => Article::where('is_featured', true)->count(),
            'active_articles' => Article::where('status', 'active')->where('is_featured', false)->count(),
            'inactive_articles' => Article::where('status', '!=', 'active')->count(),
            'site_status' => 'Live',
        ];
        $this->data['recent_messages'] = ContactMessage::orderByDesc('created_at')
            ->limit(5)
            ->get();
        $this->data['recent_articles'] = Article::with('user')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('backoffice.dashboard', $this->data);
    }
}
