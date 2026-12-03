<?php

namespace App\Laravel\Requests\Api\Admin;

use App\Laravel\Requests\ApiRequestManager;

class PasswordUpdateRequest extends ApiRequestManager
{
    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed|different:current_password',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required' => 'Current password is required.',
            'password.required' => 'A new password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.different' => 'The new password must be different from the current password.',
        ];
    }
}
