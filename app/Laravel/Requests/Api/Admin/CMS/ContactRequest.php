<?php

namespace App\Laravel\Requests\Api\Admin\CMS;

class ContactRequest extends PageRequest
{
    public function rules(): array
    {
        return [
            'title' => $this->content_rule('string|max:255'),
            'content' => $this->content_rule('string'),
            'section_label' => 'sometimes|nullable|string|max:100',
            'email' => 'sometimes|nullable|email|max:255',
            'phone' => 'sometimes|nullable|string|max:50',
            'office' => 'sometimes|nullable|string|max:255',
            'support_badge' => 'sometimes|nullable|string|max:100',
            'support_title' => 'sometimes|nullable|string|max:120',
            'support_content' => 'sometimes|nullable|string|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Page title is required.',
            'content.required' => 'Page content is required.',
            'email.email' => 'Enter a valid contact email address.',
            'section_label.max' => 'The section label may not be greater than 100 characters.',
            'email.max' => 'The email address may not be greater than 255 characters.',
            'phone.max' => 'The phone number may not be greater than 50 characters.',
            'office.max' => 'The office location may not be greater than 255 characters.',
            'support_badge.max' => 'The support badge may not be greater than 100 characters.',
            'support_title.max' => 'The support title may not be greater than 120 characters.',
            'support_content.max' => 'The support content may not be greater than 5000 characters.',
        ];
    }
}
