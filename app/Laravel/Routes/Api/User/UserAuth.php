<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::post('login', ['as' => 'login', 'uses' => 'User\AuthController@login']);
});

Route::group(['prefix' => 'auth', 'as' => 'auth.', 'middleware' => 'api.auth:api'], function () {
    Route::post('logout', ['as' => 'logout', 'uses' => 'User\AuthController@logout']);
    Route::post('refresh-token', ['as' => 'refresh_token', 'uses' => 'User\AuthController@refresh_token']);
    Route::post('check-login', ['as' => 'check_login', 'uses' => 'User\AuthController@check_login']);
});
