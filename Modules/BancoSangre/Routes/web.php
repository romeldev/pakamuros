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

Route::prefix('bancosangre')->group(function () {
    Route::get('records', 'BancoSangreController@index');
    Route::get('resources', 'BancoSangreController@resources');

    Route::prefix('donacion')->group(function () {
        Route::get('filter', 'DonacionController@filter');
        Route::get('records', 'DonacionController@records');
    });
});
