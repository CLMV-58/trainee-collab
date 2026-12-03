<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    include_once app_path("Laravel/Routes/Api/Admin/Auth.php");
    include_once app_path("Laravel/Routes/Api/Admin/AdminAccountManagement.php");
    include_once app_path("Laravel/Routes/Api/Admin/UserAccountManagement.php");
    include_once app_path("Laravel/Routes/Api/Admin/CMS.php");
    include_once app_path("Laravel/Routes/Api/Admin/ArticleStatusManagement.php");
    include_once app_path("Laravel/Routes/Api/Admin/ContactMessages.php");
    include_once app_path("Laravel/Routes/Api/Admin/Profile.php");
});
