<?php

namespace App\Laravel\Requests\Api\User;

use App\Laravel\Requests\ApiRequestManager;

class ArticleRequest extends ApiRequestManager
{
    public function rules(): array
    {
        $isUpdate = $this->route('id') !== null;

        if ($isUpdate) {
            return [
                'name' => "required|string|between:2,255|regex:/^[A-Za-z0-9'-. \s]+$/",
                'description' => 'required|string|min:2',
                'image' => 'nullable|mimes:jpeg,jpg,png|max:5000',
            ];
        }

        return [
            'name' => "required|string|between:2,255|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => 'required|string|min:2',
            'image' => 'required|mimes:jpeg,jpg,png|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Article title is required.',
            'name.between' => 'Article title must be between 2 and 255 characters.',
            'name.regex' => 'The article title contains invalid characters.',
            'description.required' => 'Article content is required.',
            'description.min' => 'Article content must be at least 2 characters.',
            'image.required' => 'An article image is required.',
            'image.mimes' => 'The article image must be a JPEG or PNG file.',
            'image.max' => 'Maximum image size is 5MB.',
        ];
    }
}
