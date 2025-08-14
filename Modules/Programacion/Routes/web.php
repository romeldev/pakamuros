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
    Route::get('/', 'ProgramacionMedicaController@index');

  //  Route::apiResource('calendarizacion','ProgramacionMedicaController');
    Route::apiResource('programacionMedica','ProgramacionMedicaController');
    Route::put('programacionMedica/{programacionMedica}/reprogramar','ProgramacionMedicaController@reprogramar');

    Route::apiResource('programacionServicio','VwProgramacionServiciosController');
    Route::apiResource('turnos','TurnoController');
    Route::apiResource('periodos','PeriodoProgramacionController');
    Route::apiResource('servicios','ServicioController');
    Route::apiResource('medico','MedicoController')
    ->parameters(['medico' => 'MedicoController']);
    

  
    Route::get('/common', 'CommonController@index');

    //Route::group(['prefix' => 'reporte', 'namespace' => 'Reportes'], function () {
      Route::get('prog-medica', 'ReporteController@programacionMedica');
      Route::get('prog-medica/excel', 'ReporteController@programacionMedicaExportExcel');
      Route::post('buscar-medico', 'ReporteController@buscarMedico');
    //});
    // ruta para reporte de formato programacines minsa
    Route::get('turnos/asistencial/excel', 'ReporteController@programacionAsistencialExcel');
});
