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

Route::prefix('sis')->group(function() {
    Route::get('/', 'SISController@index');

    Route::get('common', 'CommonController@index');

    Route::get('fua-atencion/{IdCuenta}', 'FuaAtencionController@atencion');

    // Route::put('fua-atencion', 'FuaAtencionController@generate');
    Route::post('fua-atenciones', 'FuaAtencionController@store');

});
