<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Web";

Route::group([
    'as' => "web.",
    'namespace' => $namespace,
    'middleware' => ["web"]
], function () {
    Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);;
    Route::get('about', ['as' => 'about', 'uses' => 'MainController@about']);;
    Route::get('articles', ['as' => 'articles', 'uses' => 'MainController@articles']);;
    Route::get('article/{id}', ['as' => 'article', 'uses' => 'MainController@article']);;
    Route::get('contact', ['as' => 'contact', 'uses' => 'MainController@contact']);
    Route::post('contact', ['as' => 'contact.store', 'uses' => 'MainController@submit_contact', 'middleware' => 'throttle:10,1']);
});
