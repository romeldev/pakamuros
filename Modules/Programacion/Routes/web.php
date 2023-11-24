<?php

use Illuminate\Support\Facades\Route;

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

Route::prefix('programacion')->group(function() {
    Route::get('/', 'ProgramacionAsistencialController@index');

    Route::apiResource('calendarizacion','ProgramacionAsistencialController');
    Route::apiResource('programacionServicio','VwProgramacionServiciosController');
    Route::apiResource('turnos','TurnoController');
    Route::apiResource('periodos','PeriodoProgramacionController');
    Route::apiResource('servicios','ServicioController');
  
    Route::get('/common', 'CommonController@index');
});
