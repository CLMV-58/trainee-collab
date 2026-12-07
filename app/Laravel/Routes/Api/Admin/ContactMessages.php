<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'api.auth:admin_api'], function () {
    Route::get('contact-messages', ['as' => 'contact_messages', 'uses' => 'Admin\AdminController@contact_messages']);
});
