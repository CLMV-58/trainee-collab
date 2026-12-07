<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'articles.',
    'prefix' => 'articles',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
    Route::get('deleted', ['as' => 'deleted', 'uses' => 'ArticleController@deleted']);
    Route::post('/', ['uses' => 'ArticleController@store']);
    Route::patch('/', ['uses' => 'ArticleController@update']);
    Route::delete('/', ['uses' => 'ArticleController@destroy']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'ArticleController@restore']);
});
