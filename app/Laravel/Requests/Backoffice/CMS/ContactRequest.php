<?php

namespace App\Laravel\Requests\Backoffice\CMS;

use App\Laravel\Requests\RequestManager;

class ContactRequest extends RequestManager
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'section_label' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'office' => 'nullable|string|max:255',
            'support_badge' => 'nullable|string|max:255',
            'support_title' => 'nullable|string|max:255',
            'support_content' => 'nullable|string',
        ];
    }
}
