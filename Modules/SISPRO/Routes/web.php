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

    Route::get('fua-atencion/verify/cuenta', 'FuaAtencionController@verifyCuenta');
    Route::get('fua-atencion/{fuaAtencion}/report', 'FuaAtencionController@report');

    // Route::put('fua-atencion', 'FuaAtencionController@generate');
    Route::apiResource('fua-atenciones', 'FuaAtencionController')->parameters([
        'fua-atenciones' => 'fuaAtencion'
    ]);

});
