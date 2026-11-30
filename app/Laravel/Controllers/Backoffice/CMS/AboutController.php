<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Backoffice\CMS\AboutRequest;
use App\Laravel\Models\CMS;
use App\Laravel\Models\CMSAbout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = "About CMS";
    }

    public function index(PageRequest $request)
    {
        $this->data['record'] = CMS::about();
        return view('backoffice.cms.about', $this->data);
    }

    public function update(AboutRequest $request)
    {
        DB::beginTransaction();

        try {
            $about = CMS::about() ?? new CMSAbout();
            $about->title = $request->input('title');
            $about->content = $request->input('content');
            $about->section_label = $request->input('section_label');
            $about->mission_title = $request->input('mission_title');
            $about->mission_content = $request->input('mission_content');
            $about->vision_title = $request->input('vision_title');
            $about->vision_content = $request->input('vision_content');
            $about->contact_button_label = $request->input('contact_button_label');
            $about->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "About CMS successfully updated.");
            return redirect()->route('backoffice.cms.about');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to update about CMS content.', ['exception' => $e]);

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back()->withInput();
        }
    }
}
