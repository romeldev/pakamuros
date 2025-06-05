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

Route::prefix('imagenologia')->group(function() {
    Route::get('/common', 'CommonController@index');
    Route::get('/resultado', 'MovimientoResultadoController@resultado');
    Route::get('/imagenes', 'ImagenesController@index');

    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);
    Route::delete('atenciones/{atencion}/egreso', 'AtencionController@deleteEgreso');
    Route::put('atenciones/{atencion}/egreso', 'AtencionController@saveEgreso');

    Route::post('atenciones/{atencion}/datos-adicionales', 'AtencionController@saveDatosAdicionales');

});
