<?php

namespace App\Laravel\Requests\Api\Admin\CMS;

use App\Laravel\Requests\ApiRequestManager;

abstract class PageRequest extends ApiRequestManager
{
    protected function content_rule(string $constraints): string
    {
        return $this->routeIs('api.admin.cms.*.create')
            ? 'required|'.$constraints
            : 'sometimes|required|'.$constraints;
    }

    public function withValidator($validator): void
    {
        if ($this->routeIs('api.admin.cms.*.create')) {
            return;
        }

        $validator->after(function ($validator) {
            if (! $this->hasAny(array_keys($this->rules()))) {
                $validator->errors()->add('data', 'Provide at least one page field to update.');
            }
        });
    }
}
