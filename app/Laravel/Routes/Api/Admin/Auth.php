<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'Admin\AuthController@login']);
});

Route::group(['prefix' => 'auth', 'as' => 'auth.', 'middleware' => 'api.auth:admin_api'], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'Admin\AuthController@logout']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'Admin\AuthController@refresh_token']);
    Route::post('check-login', ['as' => 'check_login', 'uses' => 'Admin\AuthController@check_login']);
    Route::post('register', ['as' => 'register', 'uses' => 'Admin\AuthController@register']);
});
