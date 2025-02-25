<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('oauth')->group(function() {
    Route::get('/test', 'OAuthController@test');

    Route::get('/profile', 'ProfileController@index')->middleware('auth')->name('oauth.profile');

    Route::get('/login', 'AuthenticateController@showLoginForm');
    Route::post('/login', 'AuthenticateController@login')->name('oauth.login');

    Route::get('/logout', 'AuthenticateController@showLogoutForm');
    Route::post('/logout', 'AuthenticateController@logout')
        ->middleware('auth')
        ->name('oauth.logout');
});
