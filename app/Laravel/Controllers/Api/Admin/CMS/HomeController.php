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
        return $this->store_page($request->validated());
    }

    public function update(HomeRequest $request, int $id)
    {
        return $this->update_page($request->validated(), $id);
    }
}
