<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'cms/contact', 'as' => 'cms.contact.', 'middleware' => 'api.auth:admin_api'], function () {
    Route::post('/', ['as' => 'index', 'uses' => 'Admin\CMS\ContactController@index']);
    Route::post('create', ['as' => 'create', 'uses' => 'Admin\CMS\ContactController@store']);
    Route::post('info/{id}', ['as' => 'info', 'uses' => 'Admin\CMS\ContactController@show']);
    Route::post('edit/{id}', ['as' => 'edit', 'uses' => 'Admin\CMS\ContactController@update']);
    Route::post('delete/{id}', ['as' => 'delete', 'uses' => 'Admin\CMS\ContactController@destroy']);
    Route::post('deleted', ['as' => 'deleted', 'uses' => 'Admin\CMS\ContactController@deleted']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'Admin\CMS\ContactController@restore']);
});
