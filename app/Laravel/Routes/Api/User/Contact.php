<?php

use Illuminate\Support\Facades\Route;

Route::post('contact', [
    'as' => 'user.contact.create',
    'uses' => 'User\ContactController@store',
    'middleware' => 'throttle:10,1',
]);
