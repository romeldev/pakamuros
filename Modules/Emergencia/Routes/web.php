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

Route::prefix('emergencia')->group(function() {

    Route::get('/common', 'CommonController@index');

    Route::get('/test', 'TestController@index');

    Route::get('/admision/meta-ingreso', 'AdmisionController@metaIngreso');

    Route::get('/admision/atenciones', 'AdmisionController@atenciones');
    Route::get('/admision/atenciones/{IdAtencion}', 'AdmisionController@show');
    Route::get('/admision/meta', 'AdmisionController@metaData');
    Route::get('/admision/buscar-paciente', 'AdmisionController@buscarPaciente');


    // Route::apiResource('/atenciones', 'AtencionController');
    Route::apiResource('/atenciones', 'AtencionController2');

    Route::post('/atenciones/validate-agregar-transf', 'AtencionController@validateAddTransf');
    Route::post('/admision/validar-infeccion-intrahos', 'AdmisionController@validarInfeccionIntrahos');


    Route::get('/transferencias', 'TransferenciaController@index');
    Route::post('/transferencias', 'TransferenciaController@store');
    Route::delete('/transferencias/{IdEstancia}', 'TransferenciaController@destroy');

    Route::post('/transferencias/{IdEstancia}/recibir', 'TransferenciaController@recibir');


    //OK
    Route::apiResource('/pacientes', 'PacienteController');
    Route::get('/pacientes/buscar/reniec-local', 'PacienteController@buscarReniecLocal');
    Route::get('/pacientes/{paciente}/show-in-atencion', 'PacienteController@showInAtencion');

});
