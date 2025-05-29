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

    Route::apiResource('atenciones', 'AtencionTopicoController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::apiResource('ecocardiograma', 'EcocardiogramaController')->parameters([
        'ecocardiograma' => 'ecocardiograma'
    ]);
    Route::get('/{ecocardiograma}/generarEcocardiograma', 'EcocardiogramaController@generarPdf');

    Route::get('buscar-atencion/{atencion}', 'AtencionController@show');

    // Route::apiResource('atenciones', 'AtencionTopicoController')->only(['index', 'show'])->parameters(['atenciones' => 'atencionTopico']);

    Route::apiResource('procedimiento-topico', 'ProcedimientoTopicoController')->parameters([
        'procedimiento-topico' => 'atencionProcedimiento'
    ]);
    Route::put('atenciones/{atencion}/sincronizaLab', 'AtencionTopicoController@updateSincronizaLab') ;

    Route::apiResource('diagnostico-topico', 'DiagnosticoTopicoController')->parameters([
        'diagnostico-topico' => 'atencionDiagnostico'
    ]);
    Route::put('diagnostico-topico/{atencionDiagnostico}/sub-clasificacion', 'DiagnosticoTopicoController@updateSubClasificacion');
    Route::get('receta-topico', 'DiagnosticoTopicoController@buscarReceta');
    Route::post('diagnostico-guardar', 'DiagnosticoTopicoController@store');

    Route::patch('atenciones/{atencion}/consulta', 'AtencionTopicoController@saveConsulta');
    Route::get('atenciones/{atencion}/consulta', 'AtencionTopicoController@getConsulta');
    Route::put('atenciones/{atencion}/egreso', 'AtencionTopicoController@saveEgreso');
    Route::delete('atenciones/{atencion}/egreso', 'AtencionTopicoController@deleteEgreso');

    Route::get('reportes/{atencion}/formato', 'AtencionTopicoController@informe');

});
