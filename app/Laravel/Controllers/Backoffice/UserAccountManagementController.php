<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Requests\PageRequest;
use App\Laravel\Models\User;
use Illuminate\Support\Facades\DB;
use App\Laravel\Requests\Backoffice\UserAccountCreateRequest;
use App\Laravel\Requests\Backoffice\UserAccountUpdateRequest;

class UserAccountManagementController extends Controller
{
    public function __construct()
    {
        $this->data['page-title'] = "User Account Management";
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = User::paginate(10);
        $this->data['deleted_records'] = User::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'deleted_page');

        return view('backoffice.user-account-management.index', $this->data);
    }

    public function create(PageRequest $request)
    {
        return view('backoffice.user-account-management.create', $this->data);
    }

    public function store(UserAccountCreateRequest $request)
    {
        DB::beginTransaction();

        try {
            $user = new User();
            $user->name = strtoupper($request->input('name'));
            $user->email = strtolower($request->input('email'));
            $user->password = bcrypt($request->input('password'));
            $user->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "User account successfully created.");
            return redirect()->route('backoffice.user_account_management.index');
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back()->withInput();
        }
    }

    public function edit(PageRequest $request, $id = null)
    {
        $this->data['record'] = User::findOrFail($id);

        return view('backoffice.user-account-management.edit', $this->data);
    }

    public function update(UserAccountUpdateRequest $request, $id = null)
    {
        DB::beginTransaction();

        try {
            $user = User::findOrFail($id);
            $user->name = strtoupper($request->input('name'));
            $user->email = strtolower($request->input('email'));
            $user->save();

            DB::commit();

            session()->flash('notification-status', "success");
            session()->flash('notification-msg', "User account successfully updated.");
            return redirect()->route('backoffice.user_account_management.index');
        } catch (\Exception $e) {
            DB::rollback();

            session()->flash('notification-status', "failed");
            session()->flash('notification-msg', "Server failed. Please try again later.");
            return redirect()->back();
        }
    }

    public function show(PageRequest $request, $id = null)
    {
        $this->data['record'] = User::findOrFail($id);

        return view('backoffice.user-account-management.show', $this->data);
    }

    public function delete(PageRequest $request)
    {
        $id = $request->input('id');
        $user = User::findOrFail($id);
        $user->delete();

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "User account successfully deleted.");
        return redirect()->route('backoffice.user_account_management.index');
    }

    public function restore(PageRequest $request)
    {
        $id = $request->input('id');
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "User account successfully restored.");
        return redirect()->route('backoffice.user_account_management.index');
    }
}
