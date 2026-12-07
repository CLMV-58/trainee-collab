<?php

namespace App\Laravel\Controllers\Api\Admin\CMS;

use App\Laravel\Requests\Api\Admin\CMS\ContactRequest;

class ContactController extends Controller
{
    protected function page(): string
    {
        return 'contact';
    }

    public function store(ContactRequest $request)
    {
        return $this->store_page($request->validated());
    }

    public function update(ContactRequest $request, int $id)
    {
        return $this->update_page($request->validated(), $id);
    }
}
