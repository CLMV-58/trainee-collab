<?php

namespace App\Laravel\Controllers\Portal;

use App\Laravel\Controllers\Portal\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Portal\CMS\ArticleRequest;
use App\Laravel\Services\ImageUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Manage Articles';
        $this->data['articles'] = Article::where('user_id', Auth::guard('user')->id())
            ->orderByDesc('updated_at')
            ->get();

        return view('portal.articles', $this->data);
    }

    public function deleted(PageRequest $request)
    {
        $this->data['page_title'] = 'Archived Articles';
        $this->data['articles'] = Article::onlyTrashed()
            ->where('user_id', Auth::guard('user')->id())
            ->orderByDesc('deleted_at')
            ->get();

        return view('portal.articles_deleted', $this->data);
    }

    public function store(ArticleRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article;
            $article->user_id = Auth::guard('user')->id();
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->status = 'active';

            $this->set_article_image($article, $request);
            $article->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');

            return redirect()->back()->withInput();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article successfully created.');

        return redirect()->route('portal.articles.index');
    }

    public function update(ArticleRequest $request)
    {
        $id = $request->input('id');
        DB::beginTransaction();

        try {
            $article = Article::where('user_id', Auth::guard('user')->id())
                ->whereKey($id)
                ->firstOrFail();

            $article->name = $request->input('name');
            $article->description = $request->input('description');

            $this->set_article_image($article, $request);
            $article->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'Server error. Please try again later.');

            return redirect()->back()->withInput();
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article successfully updated.');

        return redirect()->route('portal.articles.index');
    }

    public function destroy(PageRequest $request)
    {
        $id = $request->input('id');
        DB::beginTransaction();
        try {
            $article = Article::where('user_id', Auth::guard('user')->id())
            ->whereKey($id)
            ->firstOrFail();

            $article->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'An error occurred while deleting the article. Please try again.');

            return redirect()->route('portal.articles.index');
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article successfully deleted.');

        return redirect()->route('portal.articles.index');
    }

    public function restore(PageRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $article = Article::onlyTrashed()
                ->where('user_id', Auth::guard('user')->id())
                ->findOrFail($id);
            $article->restore();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            session()->flash('notification-status', 'failed');
            session()->flash('notification-msg', 'An error occurred while restoring the article. Please try again.');

            return redirect()->route('portal.articles.deleted');
        }

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Article successfully restored.');

        return redirect()->route('portal.articles.deleted');
    }

    private function set_article_image(Article $article, ArticleRequest $request): void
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
}
