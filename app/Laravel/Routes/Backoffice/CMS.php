<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'CMS\HomeController@index']);
    Route::post('home', ['as' => 'update_home', 'uses' => 'CMS\HomeController@update']);

    Route::get('about', ['as' => 'about', 'uses' => 'CMS\AboutController@index']);
    Route::post('about', ['as' => 'update_about', 'uses' => 'CMS\AboutController@update']);

    Route::get('contact', ['as' => 'contact', 'uses' => 'CMS\ContactController@index']);
    Route::post('contact', ['as' => 'update_contact', 'uses' => 'CMS\ContactController@update']);
});
