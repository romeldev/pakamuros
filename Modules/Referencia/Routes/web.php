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

Route::prefix('referencia')->group(function() {
    
    Route::get('common', 'CommonController@index');
    
    Route::get('consultar', 'ReferenciaController@consultar');


    Route::apiResource('/referencias', 'ReferenciaController@index');

    Route::get('/referencias/{id}/reporte', 'ReferenciaController@reporte');

    Route::get('/solicitud/{atencion}', 'ReferenciaController@solicitud');
});
