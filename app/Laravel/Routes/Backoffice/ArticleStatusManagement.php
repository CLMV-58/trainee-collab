<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'article-status-management', 'as' => 'article_status_management.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleStatusController@index']);
    Route::post('toggle/{id}', ['as' => 'toggle', 'uses' => 'ArticleStatusController@toggle_status']);
    Route::post('toggle-featured/{id}', ['as' => 'toggle_featured', 'uses' => 'ArticleStatusController@toggle_featured']);
});
