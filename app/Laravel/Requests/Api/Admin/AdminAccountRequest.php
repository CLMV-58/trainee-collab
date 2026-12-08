<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class AdminAccountRequest extends ApiRequestManager
{
    public function rules(): array
    {
        $isUpdate = $this->route('id') !== null;

        if ($isUpdate) {
            return [
                'name' => 'sometimes|required|string|max:255',
                'email' => [
                    'sometimes',
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('admin', 'email')->ignore($this->route('id')),
                ],
                'password' => 'sometimes|required|string|min:8|confirmed',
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
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
