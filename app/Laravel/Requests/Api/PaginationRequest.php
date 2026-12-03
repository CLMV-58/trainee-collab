<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class PaginationRequest extends ApiRequestManager
{
    public function input($key = null, $default = null)
    {
        $input = array_merge($this->query->all(), parent::input());

        return data_get($input, $key, $default);
    }

    public function rules(): array
    {
        return [
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'page.integer' => 'Page must be a positive whole number.',
            'page.min' => 'Page must be at least 1.',
            'per_page.integer' => 'Items per page must be a whole number.',
            'per_page.min' => 'Items per page must be at least 1.',
            'per_page.max' => 'Items per page may not be greater than 100.',
        ];
    }
}
