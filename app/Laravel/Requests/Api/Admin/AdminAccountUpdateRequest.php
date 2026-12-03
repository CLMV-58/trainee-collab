<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;
use Illuminate\Validation\Rule;

class AdminAccountUpdateRequest extends ApiRequestManager
{
    public function rules(): array
    {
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

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->hasAny(['name', 'email', 'password'])) {
                $validator->errors()->add('data', 'Provide at least one account field to update.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name cannot be empty.',
            'email.required' => 'Email address cannot be empty.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password cannot be empty.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
