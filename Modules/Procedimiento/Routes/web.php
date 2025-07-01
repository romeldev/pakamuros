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

Route::prefix('procedimiento')->group(function() {
    
    //Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);
    Route::apiResource('ordenes', 'AtencionController')->parameters(['ordenes' => 'orden']);
    Route::delete('atenciones/{atencion}/egreso', 'AtencionController@deleteEgreso');
    Route::put('atenciones/{atencion}/egreso', 'AtencionController@saveEgreso');

    Route::post('ordenes/{orden}/datos-orden', 'AtencionController@saveDatosOrden');

    Route::get('buscar/solicitud', 'AtencionController@buscarSolicitud');
    
});
