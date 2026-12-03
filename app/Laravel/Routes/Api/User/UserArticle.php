<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'articles', 'as' => 'articles.', 'middleware' => 'api.auth:api'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'User\ArticleController@index']);
    Route::post('create', ['as' => 'create', 'uses' => 'User\ArticleController@store']);
    Route::post('info/{id?}', ['as' => 'info', 'uses' => 'User\ArticleController@show']);
    Route::post('edit/{id?}', ['as' => 'edit', 'uses' => 'User\ArticleController@update']);
    Route::post('delete/{id?}', ['as' => 'delete', 'uses' => 'User\ArticleController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'User\ArticleController@deleted']);
    Route::post('restore/{id?}', ['as' => 'restore', 'uses' => 'User\ArticleController@restore']);
});
