<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'api.auth:admin-api'], function () {
    Route::post('profile/password', ['as' => 'profile.password', 'uses' => 'Admin\AuthController@update_own_password']);
});
