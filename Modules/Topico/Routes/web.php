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

Route::prefix('topico')->group(function() {
    Route::get('/', 'TopicoController@index');
    Route::get('common', 'CommonController@index');

    Route::apiResource('cardiologia/atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::apiResource('cardiologia/ecocardiograma', 'EcocardiogramaController')->parameters([
        'ecocardiograma' => 'ecocardiograma'
    ]);

});
