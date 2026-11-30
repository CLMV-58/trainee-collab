<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Backoffice\CMS\HomeRequest;
use App\Laravel\Models\CMS;
use App\Laravel\Models\CMSHome;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = "Home CMS";
    }

    public function index(PageRequest $request)
    {
        $this->data['record'] = CMS::home();
        return view('backoffice.cms.home', $this->data);
    }

    public function update(HomeRequest $request)
    {
        DB::beginTransaction();

        try {
            $home = CMS::home() ?? new CMSHome();
            $home->title = $request->input('title');
            $home->content = $request->input('content');
            $home->badge_text = $request->input('badge_text');
            $home->primary_button_label = $request->input('primary_button_label');
            $home->secondary_button_label = $request->input('secondary_button_label');
            $home->featured_label = $request->input('featured_label');
            $home->featured_title = $request->input('featured_title');
            $home->featured_link_label = $request->input('featured_link_label');
            $home->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Home CMS successfully updated.");
            return redirect()->route('backoffice.cms.home');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to update home CMS content.', ['exception' => $e]);

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back()->withInput();
        }
    }
}
