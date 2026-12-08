<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'users', 'as' => 'users.', 'middleware' => 'api.auth:admin-api'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'Admin\UserController@index']);
    Route::post('create', ['as' => 'create', 'uses' => 'Admin\UserController@store']);
    Route::post('info/{id?}', ['as' => 'info', 'uses' => 'Admin\UserController@show']);
    Route::post('edit/{id?}', ['as' => 'edit', 'uses' => 'Admin\UserController@update']);
    Route::post('delete/{id?}', ['as' => 'delete', 'uses' => 'Admin\UserController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'Admin\UserController@deleted']);
    Route::post('restore/{id?}', ['as' => 'restore', 'uses' => 'Admin\UserController@restore']);
});
