<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms', 'as' => 'cms.'], function () {
    Route::get('home', ['as' => 'home', 'uses' => 'CMS\HomeController@index']);
    Route::post('home', ['uses' => 'CMS\HomeController@update']);

    Route::get('about', ['as' => 'about', 'uses' => 'CMS\AboutController@index']);
    Route::post('about', ['uses' => 'CMS\AboutController@update']);

    Route::get('contact', ['as' => 'contact', 'uses' => 'CMS\ContactController@index']);
    Route::post('contact', ['uses' => 'CMS\ContactController@update']);
});
