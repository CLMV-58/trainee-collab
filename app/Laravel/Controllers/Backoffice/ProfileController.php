<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Requests\Backoffice\AdminAccountUpdateRequest;
use App\Laravel\Requests\Backoffice\AdminChangePasswordRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = "Profile";
    }

    public function show(PageRequest $request)
    {
        $this->data['record'] = Auth('admin')->user();

        return view('backoffice.profile.show', $this->data);
    }

    public function edit(PageRequest $request)
    {
        $this->data['record'] = Auth('admin')->user();

        return view('backoffice.profile.edit', $this->data);
    }

    public function update(AdminAccountUpdateRequest $request)
    {
        DB::beginTransaction();

        try {
            $admin = Auth('admin')->user();
            $admin->name = strtoupper($request->input('name'));
            $admin->email = strtolower($request->input('email'));

            if ($request->filled('password')) {
                $admin->password = bcrypt($request->input('password'));
            }

            if ($request->hasFile('profile_photo')) {
                if ($admin->profile_photo_path) {
                    Storage::disk('public')->delete($admin->profile_photo_path);
                }

                $admin->profile_photo_path = $request->file('profile_photo')->store('profile-photos/admin', 'public');
            }

            $admin->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Profile successfully updated.");
            return redirect()->route('backoffice.profile.show');
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back();
        }
    }

    public function password(PageRequest $request)
    {
        $this->data['record'] = Auth('admin')->user();

        return view('backoffice.profile.password', $this->data);
    }

    public function update_password(AdminChangePasswordRequest $request)
    {
        $admin = Auth('admin')->user();

        // Require administrator's current password verification
        if (!Hash::check($request->input('current_password'), $admin->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'The current password you provided is incorrect.'])
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $admin->password = Hash::make($request->input('password'));
            $admin->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "Password successfully updated.");
            return redirect()->route('backoffice.profile.show');
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back();
        }
    }
}
