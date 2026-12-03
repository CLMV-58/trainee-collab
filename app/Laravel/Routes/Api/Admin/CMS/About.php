<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms/about', 'as' => 'cms.about.', 'middleware' => 'api.auth:admin_api'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'Admin\CMS\AboutController@index']);
    Route::post('create', ['as' => 'create', 'uses' => 'Admin\CMS\AboutController@store']);
    Route::post('info/{id}', ['as' => 'info', 'uses' => 'Admin\CMS\AboutController@show']);
    Route::post('edit/{id}', ['as' => 'edit', 'uses' => 'Admin\CMS\AboutController@update']);
    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'Admin\CMS\AboutController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'Admin\CMS\AboutController@deleted']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'Admin\CMS\AboutController@restore']);
});
