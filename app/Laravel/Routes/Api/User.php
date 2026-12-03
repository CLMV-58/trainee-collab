<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
    include_once app_path("Laravel/Routes/Api/User/UserAuth.php");
    include_once app_path("Laravel/Routes/Api/User/UserArticle.php");
});
