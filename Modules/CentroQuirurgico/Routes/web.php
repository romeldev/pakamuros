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

use Illuminate\Support\Facades\Route;

Route::prefix('cqx')->group(function () {
    Route::get('common', 'CommonController@index');

    Route::prefix('sop')->group(function () {

        Route::prefix('solicitud')->group(function () {
            Route::post('complicacion', 'SOPSolicitudController@complicacionStore');
            Route::post('consecuencia-notratam', 'SOPSolicitudController@consecuenciaNotratamStore');
            Route::get('records', 'SOPSolicitudController@records');
            Route::get('filter', 'SOPSolicitudController@filter');
            Route::get('print/{solicitud}', 'SOPSolicitudController@print');
        });
        Route::resource('solicitud', SOPSolicitudController::class);

        Route::resource('programacion-cab', SOPProgramacionCabController::class);
        Route::resource('programacion', SOPProgramacionController::class);
    });

    Route::apiResource('reportes-anestesiologicos', ReporteAnestesiologoController::class)->parameters([
        'reportes-anestesiologicos' => 'reporteAnestesiologo'
    ]);

});
