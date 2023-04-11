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

Route::prefix('enfermeria')->group(function() {

    Route::get('common', 'CommonController@index');


    Route::get('camas', 'GestionCamaController@index');
    Route::get('camas/transferencias-pendientes', 'GestionCamaController@transferenciasPedientes');
    Route::post('camas/recibir-transferencia', 'GestionCamaController@recibirTransferencia');



    Route::apiResource('/signos-vitales', 'SignoVitalController')->parameters([
        'signos-vitales' => 'signoVital'
    ]);

});
