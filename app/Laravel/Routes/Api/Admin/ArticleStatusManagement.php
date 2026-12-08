<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'api.auth:admin-api'], function () {
    Route::post('articles/{id}/toggle-status', ['as' => 'articles.toggle_status', 'uses' => 'Admin\AdminController@toggle_article_status']);
});
