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

Route::group(["middleware" => "auth", "prefix" => 'bancosangre'], function () {
    Route::get('common', 'CommonController@index');


    // Route::get('records', 'BancoSangreController@index');
    // Route::get('resources', 'BancoSangreController@resources');

    Route::group(['prefix' => 'donacion', 'namespace' => 'Seleccion'],function () {

        Route::apiResource('seleccion', 'SeleccionController')->only(['index', 'store', 'show', 'update', 'destroy'])->parameters(['seleccion' => 'solicitud']);
        Route::get('seleccion/print/{solicitud}', 'SeleccionController@print');
        Route::apiResource('postulante', 'PostulanteController')->only(['store', 'show', 'update'])->parameters(['postulante' => 'postulante']);
        Route::apiResource('examen-predonacion', 'ExamenPreDonacionController')->only(['store', 'show', 'update'])->parameters(['examen-predonacion' => 'examenPreDonacion']);
        Route::apiResource('examen-fisico', 'ExamenFisicoController')->only(['store', 'show', 'update'])->parameters(['examen-fisico' => 'examenFisico']);
        Route::apiResource('cuestionario-examinador', 'CuestionarioExaminadorController')->only(['store', 'show', 'update'])->parameters(['cuestionario-examinador' => 'solicitud']);
        Route::apiResource('precalificacion', 'PreCalificacionController')->only(['store', 'show', 'update']);
        Route::get('export-excel/', 'SeleccionController@exportExcel');

        // Route::prefix('seleccion')->group(function () {

        //     Route::get('print/{solicitud}', 'SolicitudDonacionController@print');
        //     Route::get('filter', 'SolicitudDonacionController@filter');
        //     Route::get('records', 'SolicitudDonacionController@records');
        //     Route::get('{solicitud}', 'SolicitudDonacionController@show');
        //     Route::post('/', 'SolicitudDonacionController@store');
        //     Route::put('/{solicitud}', 'SolicitudDonacionController@edit');
        //     Route::delete('/{solicitud}', 'SolicitudDonacionController@destroy');
        // });
        // Route::prefix('examenfisico')->group(function () {

        //     Route::post('/', 'ExamenFisicoController@store');
        //     Route::put('/{examen}', 'ExamenFisicoController@edit');
        // });
        // Route::prefix('examen-pre-donacion')->group(function () {

        //     Route::post('/', 'ExamenPreDonacionController@store');
        //     Route::put('/{examen}', 'ExamenPreDonacionController@edit');
        // });
        // Route::prefix('cuestionario')->group(function () {

        //     Route::post('/', 'ProtocoloSeleccionController@store');
        //     Route::put('/{solicitud}', 'ProtocoloSeleccionController@edit');
        // });
        // Route::prefix('protocolo/part-4')->group(function () {

        //     Route::post('/', 'CuestEntrevController@store');
        //     Route::put('/{solicitud}', 'CuestEntrevController@edit');
        // });
        //Postulante Resources
        // Route::prefix('postulante')->group(function () {

        //     Route::get('by_postulante_id/{postulanteId}', 'PostulanteController@showByPacienteId');
        // });

        // Route::prefix('precalificacion')->group(function () {
        //     Route::post('/', 'PrecalificacionController@store');
        //     Route::put('/{precalificacion}', 'PrecalificacionController@edit');
        // });
    });
});
