<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admins', 'as' => 'admins.', 'middleware' => 'api.auth:admin_api'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'Admin\AdminController@index']);
    Route::post('create', ['as' => 'create', 'uses' => 'Admin\AdminController@store']);
    Route::post('info/{id?}', ['as' => 'info', 'uses' => 'Admin\AdminController@show']);
    Route::post('edit/{id?}', ['as' => 'edit', 'uses' => 'Admin\AdminController@update']);
    Route::post('delete/{id?}', ['as' => 'delete', 'uses' => 'Admin\AdminController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'Admin\AdminController@deleted']);
    Route::post('restore/{id?}', ['as' => 'restore', 'uses' => 'Admin\AdminController@restore']);
});
