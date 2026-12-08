<?php

namespace App\Laravel\Requests\Backoffice;

use App\Laravel\Requests\RequestManager;
use Illuminate\Validation\Rule;

class AdminAccountRequest extends RequestManager
{
    public function rules(): array
    {
        $isUpdate = $this->route('id') !== null;

        if ($isUpdate) {
            return [
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('admin', 'email')->ignore($this->route('id')),
                ],
                'password' => 'nullable|string|min:8|confirmed',
                'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ];
        }

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admin', 'email'),
            ],
            'password' => 'required|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'The email address may not be greater than 255 characters.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'profile_photo.image' => 'The profile picture must be an image.',
            'profile_photo.mimes' => 'Use a JPG, PNG, or WebP image.',
            'profile_photo.max' => 'The profile picture may not be larger than 2 MB.',
        ];
    }
}
