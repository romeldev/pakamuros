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

Route::prefix('firma')->group(function() {

    Route::get('/archivos/{archivo}', 'ArchivoController@show');
    Route::get('/archivos/{archivo}/bajar', 'ArchivoController@bajar');
    Route::post('/archivos/{archivo}/subir', 'ArchivoController@subir');
    Route::post('/archivos/{archivo}/error', 'ArchivoController@error');

    // Route::post('/api/ordenes', 'OrdenController@store');
});
