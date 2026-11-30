<?php


use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group([
    'as' => "api.",
    'namespace' => $namespace,
    'middleware' => ["api"]
], function () {
    Route::get('/', 'SettingController@health')->name('health');

    Route::get('cms/{page}', 'PublicController@cms')->name('public.cms');
    Route::get('public/articles', 'PublicController@articles')->name('public.articles');
    Route::get('public/articles/{id}', 'PublicController@showArticle')->name('public.articles.show');
    Route::post('contact', 'PublicController@submitContact')->middleware('throttle:10,1')->name('public.contact');

    Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
        Route::post('auth/login', 'AdminController@login')->name('login');

        Route::group(['middleware' => 'auth:admin_api'], function () {
            Route::post('auth/register', 'AdminController@registerAdmin')->name('register');
            Route::post('profile/password', 'AdminController@updateOwnPassword')->name('profile.password');
            Route::post('users/create', 'AdminController@createUser')->name('users.create');
            Route::post('articles/{id}/toggle-status', 'AdminController@toggleArticleStatus')->name('articles.toggle_status');
            Route::get('contact-messages', 'AdminController@contactMessages')->name('contact_messages');
        });
    });

    include app_path("Laravel/Routes/Api/Auth.php");

    Route::group(['middleware' => "api.auth"], function () {
        Route::group(['prefix' => "profile", 'as' => 'profile.'], function () {
            Route::post('info', 'ProfileController@show')->name('info');
        });

        include app_path("Laravel/Routes/Api/Article.php");
    });
});
