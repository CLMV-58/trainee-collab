<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'article-status-management', 'as' => 'article_status_management.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleStatusController@index']);
    Route::post('/', ['uses' => 'ArticleStatusController@toggle_status']);
    Route::patch('/', ['uses' => 'ArticleStatusController@toggle_featured']);
});
