<?php

namespace App\Laravel\Requests\Web;

use App\Laravel\Requests\RequestManager;

class ContactMessageRequest extends RequestManager
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string|min:5|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Your name is required.',
            'name.max' => 'Your name may not be greater than 255 characters.',
            'email.required' => 'Your email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'The email address may not be greater than 255 characters.',
            'subject.max' => 'The subject may not be greater than 255 characters.',
            'content.required' => 'Please enter your message.',
            'content.min' => 'Your message must be at least 5 characters long.',
            'content.max' => 'Your message may not be greater than 5000 characters.',
        ];
    }
}
