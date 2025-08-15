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

Route::prefix('his')->group(function() {
    Route::get('common', 'CommonController@index');
    Route::apiResource('/atenciones-his', 'HisController')->parameters([
        'atenciones-his' => 'his'
    ]);

    //Route::delete('delete/{programacion}', 'HisController@destroyProgramacion');
    Route::get('programacion/{programacion}/atenciones', 'HisController@atencionesProgramacion');

    Route::get('genera-hoja/{programacion}', 'HisController@generaHojaHis');

    Route::post('atenciones-his/{his}/send', 'HisMinsaController@send');
    
    Route::post('registrar', 'HisController@registrar');
    Route::get('config', 'HisController@hisearAtencion');
    Route::get('atencion', 'HisController@atencion');
    Route::get('reporte/pdf', 'HisController@reporteHis');
    Route::get('select-procedimiento', 'HisController@searchProcedimiento');

    Route::get('buscar/atenciones', 'HisController@buscarAtenciones');


    Route::apiResource('/otra-actividad', 'OtraActividadController')->parameters([
        'otra-actividad' => 'otraActividad'
    ]);

    Route::prefix('buscar')->group(function() {
        Route::post('medico', 'BuscarController@buscarMedico');
        Route::post('empleado', 'BuscarController@buscarEmpleado');
        Route::get('actividad', 'BuscarController@buscarActividad');
    });

    Route::get('actividad', 'BuscarController@buscarActividad');
    Route::get('build/data', 'HisController@buildData');

    Route::get('medico/programacion', 'HisController@getProgramacionMedico');

    Route::prefix('/reporte')->group(function(){
        Route::get('productividad', 'ReporteController@productividad');
    });


    //Integracion minsa
    Route::prefix('HISMINSA')->group(function(){
        Route::get('listar-periodos', 'HisMinsaController@listarPeriodos');
        Route::get('consultar-periodo', 'HisMinsaController@consultarPeriodo');
        Route::post('delete', 'HisMinsaController@delete');
        Route::get('view-trama/{his}', 'HisMinsaController@viewTrama');
    });
    


});
