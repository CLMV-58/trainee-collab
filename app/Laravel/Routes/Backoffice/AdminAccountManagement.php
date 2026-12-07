<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin-account-management', 'as' => 'admin_account_management.'], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'AdminAccountManagementController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'AdminAccountManagementController@create']);
    Route::post('create', ['as' => 'store', 'uses' => 'AdminAccountManagementController@store']);
    Route::get('edit/{id}', ['as' => 'edit', 'uses' => 'AdminAccountManagementController@edit']);
    Route::post('edit/{id}', ['as' => 'update', 'uses' => 'AdminAccountManagementController@update']);
    // Route::get('password/{id}', ['as' => 'password', 'uses' => 'AdminAccountManagementController@password']);
    // Route::post('password/{id}', ['as' => 'update_password', 'uses' => 'AdminAccountManagementController@update_password']);
    Route::get('show/{id}', ['as' => 'show', 'uses' => 'AdminAccountManagementController@show']);
    Route::post('restore/{id}', ['as' => 'restore', 'uses' => 'AdminAccountManagementController@restore']);
    Route::delete('delete/{id}', ['as' => 'delete', 'uses' => 'AdminAccountManagementController@delete']);
});
