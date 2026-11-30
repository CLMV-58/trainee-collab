<?php

namespace App\Laravel\Requests\Backoffice\CMS;

use App\Laravel\Requests\RequestManager;

class HomeRequest extends RequestManager
{
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'badge_text' => 'nullable|string|max:255',
            'primary_button_label' => 'nullable|string|max:255',
            'secondary_button_label' => 'nullable|string|max:255',
            'featured_label' => 'nullable|string|max:255',
            'featured_title' => 'nullable|string|max:255',
            'featured_link_label' => 'nullable|string|max:255',
        ];
    }
}
