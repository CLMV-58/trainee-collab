<?php

namespace App\Laravel\Requests\Web;

use App\Laravel\Requests\RequestManager;

class ContactMessageRequest extends RequestManager
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string|min:5|max:5000',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Your name is required.',
            'email.required' => 'Your email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'content.required' => 'Please enter your message.',
            'content.min' => 'Your message must be at least 5 characters long.',
        ];
    }
}
