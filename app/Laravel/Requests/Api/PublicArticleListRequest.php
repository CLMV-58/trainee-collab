<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class PublicArticleListRequest extends ApiRequestManager
{
    public function validationData(): array
    {
        return array_merge(parent::validationData(), $this->query->all());
    }

    public function rules(): array
    {
        return [
            'filter' => 'sometimes|string|in:all,featured',
            'search' => 'sometimes|string|max:255',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'filter.in' => 'Filter must be either all or featured.',
            'search.max' => 'Search may not be greater than 255 characters.',
            'page.integer' => 'Page must be a positive whole number.',
            'page.min' => 'Page must be at least 1.',
            'per_page.integer' => 'Items per page must be a whole number.',
            'per_page.min' => 'Items per page must be at least 1.',
            'per_page.max' => 'Items per page may not be greater than 100.',
        ];
    }
}
