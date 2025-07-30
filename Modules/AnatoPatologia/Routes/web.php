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

Route::prefix('anatopatologia')->group(function() {
    Route::get('/', 'AnatoPatologiaController@index');
    Route::get('common', 'CommonController@index');

    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::get('solicitudes/buscar', 'SolicitudesController@buscarPorCodigo');

    Route::apiResource('solicitudes', 'SolicitudesController')->parameters([
        'solicitudes' => 'solicitude'
    ]);
    Route::post('/solicitudes/{id}/procesar', 'SolicitudesController@procesar');

    
    Route::apiResource('informes', 'InformesController')->only(['index', 'update', 'show', 'destroy'])->parameters([
        'informes' => 'informe'
    ]);
    Route::post('/informes/{id}/revertirInforme', 'InformesController@revertirInforme');
    
    Route::get('/reportes/solicitudes', 'ResultadosController@listInformes');
    Route::get('excel/', 'ResultadosController@excel');

    Route::apiResource('subprocesos', 'SubprocesosController')->parameters([
        'subprocesos' => 'subproceso'
    ]);
    Route::apiResource('microscopia', 'MicroscopiaController')->parameters([
        'microscopia' => 'microscopia'
    ]);
    Route::post('/microscopia/{id}/finalizar', 'MicroscopiaController@finalizar');


    Route::apiResource('resultados', 'ResultadosController')->parameters([
        'resultados' => 'resultado'
    ]);
    Route::post('/resultados/{id}/revertirResultado', 'InformesController@revertirResultado');

    
    Route::apiResource('atencion-procedimientos', 'AtencionProcedimientoController')
        ->parameters(['atencion-procedimientos' => 'atencionProcedimiento']);
        
    // REPORTES
    Route::get('solicitudes/{solicitude}/solicitud', 'SolicitudesController@solicitud');
    Route::get('resultados/{informe}/informe', 'ResultadosController@informe');

    Route::get('/informes/historial/{idAtencion}', 'InformesController@historial');
    Route::get('/historial-paciente/{idPaciente}', 'InformesController@historialPorPaciente');
});
