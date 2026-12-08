<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms/home', 'as' => 'cms.home.', 'middleware' => 'api.auth:admin-api'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'Admin\CMS\HomeController@index']);
    Route::post('create', ['as' => 'create', 'uses' => 'Admin\CMS\HomeController@store']);
    Route::post('info/{id}', ['as' => 'info', 'uses' => 'Admin\CMS\HomeController@show']);
    Route::post('edit/{id}', ['as' => 'edit', 'uses' => 'Admin\CMS\HomeController@update']);
    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'Admin\CMS\HomeController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'Admin\CMS\HomeController@deleted']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'Admin\CMS\HomeController@restore']);
});
