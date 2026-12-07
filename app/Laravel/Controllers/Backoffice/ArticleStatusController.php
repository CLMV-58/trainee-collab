<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use Illuminate\Support\Facades\DB;

class ArticleStatusController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = "Article Status Management";
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = Article::with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('backoffice.article-status-management.index', $this->data);
    }

    public function toggle_status(PageRequest $request)
    {
        $id = $request->input('id');
        DB::beginTransaction();

        try {
            $article = Article::findOrFail($id);
            $article->status = $article->status === 'active' ? 'inactive' : 'active';
            $article->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Article status successfully updated to " . ucfirst($article->status) . ".");
            return redirect()->route('backoffice.article_status_management.index');
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back();
        }
    }

    public function toggle_featured(PageRequest $request)
    {
        $id = $request->input('id');
        $article = Article::findOrFail($id);
        $article->is_featured = ! (bool) $article->is_featured;
        $article->save();

        session()->flash('notification-status', 'success');
        session()->flash(
            'notification-msg',
            $article->is_featured
                ? 'Article successfully marked as featured.'
                : 'Article successfully removed from featured articles.'
        );

        return redirect()->route('backoffice.article_status_management.index');
    }
}
