<?php

use Illuminate\Http\Request;

Route::prefix('auth')->group(function() {

    Route::get('avatar/{id}', 'AuthController@avatar');

    Route::post('login', 'AuthController@login');
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', 'AuthController@logout');
        Route::get('user', 'AuthController@user');
        Route::get('system', 'AuthController@system');
    });

});