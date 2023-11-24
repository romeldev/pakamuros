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

Route::prefix('programas')->group(function() {
    Route::get('common', 'CommonController@index');


    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])
        ->parameters(['atenciones' => 'atencion']);

    Route::put('controles-gestantes/{atencion}/filiacion', 'ControlGestanteController@updateFiliacionAntecedentes');
    Route::put('controles-gestantes/{atencion}/basales', 'ControlGestanteController@updateDatosBasales');
    Route::put('controles-gestantes/{atencion}/control', 'ControlGestanteController@updateControlPrenatal');



});
