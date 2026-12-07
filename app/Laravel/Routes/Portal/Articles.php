<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'articles.',
    'prefix' => 'articles',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleController@index']);
    Route::post('/', ['uses' => 'ArticleController@store']);
    Route::patch('/', ['uses' => 'ArticleController@update']);
    Route::delete('/', ['uses' => 'ArticleController@destroy']);
});
