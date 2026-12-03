<?php

namespace App\Laravel\Controllers\Api\Admin\CMS;

use App\Laravel\Requests\Api\Admin\CMS\AboutRequest;

class AboutController extends Controller
{
    protected function page(): string
    {
        return 'about';
    }

    public function store(AboutRequest $request)
    {
        return $this->storePage($request->validated());
    }

    public function update(AboutRequest $request, int $id)
    {
        return $this->updatePage($request->validated(), $id);
    }
}
