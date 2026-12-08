<?php

namespace App\Laravel\Controllers\Api\User;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\Api\User\ContactMessageRequest;

class ContactController extends Controller
{
    public function store(ContactMessageRequest $request)
    {
        $data = $request->validated();

        $message = new ContactMessage;
        $message->fill([
            'name' => strtoupper(strip_tags($data['name'])),
            'email' => strtolower(trim($data['email'])),
            'subject' => isset($data['subject']) ? strip_tags($data['subject']) : null,
            'content' => strip_tags($data['content']),
        ]);
        $message->save();

        return response()->json([
            'status' => true,
            'status_code' => 'CONTACT_MESSAGE_SENT',
            'msg' => 'Your message has been sent.',
            'data' => $message,
        ], 201);
    }
}
