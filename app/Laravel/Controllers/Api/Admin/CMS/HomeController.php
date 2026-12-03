<?php

namespace App\Laravel\Controllers\Api\Admin\CMS;

use App\Laravel\Requests\Api\Admin\CMS\HomeRequest;

class HomeController extends Controller
{
    protected function page(): string
    {
        return 'home';
    }

    public function store(HomeRequest $request)
    {
        return $this->storePage($request->validated());
    }

    public function update(HomeRequest $request, int $id)
    {
        return $this->updatePage($request->validated(), $id);
    }
}
