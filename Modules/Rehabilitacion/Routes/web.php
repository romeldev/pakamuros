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

Route::prefix('rehabilitacion')->group(function() {
    Route::get('/', 'RehabilitacionController@index');

    Route::get('common', 'CommonController@index');

    Route::apiResource('ordenes-terapias', 'OrdenTerapiaController')->parameters([
        'ordenes-terapias' => 'ordenTerapia'
    ]);

    Route::get('ordenes-terapias/{ordenTerapia}/hoja-medico', 'OrdenTerapiaController@hojaMedico');
    Route::get('ordenes-terapias/{ordenTerapia}/ticket-medico', 'OrdenTerapiaController@ticketMedico');
    Route::get('ordenes-terapias/{ordenTerapia}/hoja-tecnologo', 'OrdenTerapiaController@hojaTecnologo');

    Route::put('ordenes-terapias/{ordenTerapia}/estado', 'OrdenTerapiaController@updateEstado');
    Route::get('ordenes/terapias', 'OrdenTerapiaController@ordenes');
    Route::get('ordenes-terapias/{ordenTerapia}/triaje-ce', 'OrdenTerapiaController@triajeCE');

    Route::apiResource('sesiones-terapias', 'SesionTerapiaController')->parameters([
        'sesiones-terapias' => 'sesionTerapia'
    ]);

    Route::put('sesiones-terapias/{sesionTerapia}/ejecucion', 'SesionTerapiaController@storeEjecucion');
    Route::delete('sesiones-terapias/{sesionTerapia}/ejecucion', 'SesionTerapiaController@destroyEjecucion');

    Route::post('sesion-terapia-triaje', 'SesionTerapiaController@storeTriaje');
    Route::put('sesion-terapia-triaje/{sesionTerapia}', 'SesionTerapiaController@updateTriaje');
});
