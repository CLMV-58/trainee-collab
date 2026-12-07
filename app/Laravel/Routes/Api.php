<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group([
    'as' => "api.",
    'namespace' => $namespace,
    'middleware' => ["api"]
], function () {
    Route::get('/', ['as' => 'health', 'uses' => 'SettingController@health']);

    Route::get('cms/{page}', ['as' => 'public.cms', 'uses' => 'MainController@cms']);
    Route::get('public/articles', ['as' => 'public.articles', 'uses' => 'MainController@articles']);
    Route::get('public/articles/{id}', ['as' => 'public.articles.show', 'uses' => 'MainController@show_article']);
    include_once app_path("Laravel/Routes/Api/User/Contact.php");

    include_once app_path("Laravel/Routes/Api/Admin.php");
    include_once app_path("Laravel/Routes/Api/User.php");
});
