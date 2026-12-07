<?php

namespace App\Laravel\Controllers\Backoffice;

use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;

class ContactMessageController extends Controller
{
    public function __construct()
    {
        $this->data['page_title'] = "Contact Messages";
    }

    public function index(PageRequest $request)
    {
        $this->data['records'] = ContactMessage::orderByDesc('created_at')->paginate(10);

        return view('backoffice.contact-messages.index', $this->data);
    }

    public function delete(PageRequest $request)
    {
        $id = $request->input('id');
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        session()->flash('notification-status', "success");
        session()->flash('notification-msg', "Contact message successfully deleted.");
        return redirect()->route('backoffice.contact_messages.index');
    }
}
