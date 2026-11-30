<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'contact-messages', 'as' => 'contact_messages.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ContactMessageController@index']);
    Route::delete('delete/{id}', ['as' => 'delete', 'uses' => 'ContactMessageController@delete']);
});
