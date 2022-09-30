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


    Route::get('/atenciones', 'AtencionController@index');
    Route::get('/atenciones/{id}', 'AtencionController@show');
    Route::post('/atenciones', 'AtencionController@store');
    Route::put('/atenciones/{id}', 'AtencionController@update');




    Route::post('/admision/validate-agregar-transf', 'AdmisionController@validateAddTransf');

    Route::post('/admision/validar-infeccion-intrahos', 'AdmisionController@validarInfeccionIntrahos');
});
