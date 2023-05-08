<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'ce'], function () {

    Route::get('common', 'CommonController@index');

    // ATENCIONES
    Route::group(['prefix' => 'atencion'], function () {

        // ATENCIONES ODONTOLOGICAS - CONSULTA EXTERNA
        Route::group(['prefix' => 'odonto', 'namespace' => 'Odonto'], function () {
            Route::group(['prefix' => 'tratamiento'], function () {
                Route::get('{evaluacion}/records', 'TratamientoController@records');
                Route::post('{evaluacion}/last', 'TratamientoController@lastCondDental');
                Route::post('{evaluacion}', 'TratamientoController@store');
            });
            Route::post('', 'EvaluacionController@store');
            Route::put('/{evaluacion}', 'EvaluacionController@update');
            Route::post('/{evaluacion}', 'EvaluacionController@crudResource');
            Route::get('filter', 'EvaluacionController@filter');
            Route::get('records', 'EvaluacionController@records');
            Route::get('print/{evaluacion}', 'EvaluacionController@print');
            Route::get('{type}', 'EvaluacionController@download');
        });


        Route::group(['prefix' => 'ordenes-medicas'], function () {
            Route::get('filter', 'OrdenesMedicasController@filter');
            Route::get('records', 'OrdenesMedicasController@records');
        });
    });

    Route::apiResource('triajes', 'TriajeController');
    Route::get('triajes/buscar/atencion-cuenta', 'TriajeController@buscarAtencionCuenta');
    Route::get('triajes/buscar/atencion-paciente/{paciente}', 'TriajeController@buscarAtencionPaciente');
});


Route::group(['prefix' => 'externa'], function () {

    Route::get('common', 'CommonController@index');

    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::put('atenciones/{atencion}/consulta', 'AtencionController@saveConsulta');
    Route::get('atenciones/{atencion}/consulta', 'AtencionController@getConsulta');

    Route::apiResource('terapias-planes', 'TerapiaPlanController')->parameters([
        'terapias-planes' => 'terapiaPlan'
    ]);

    Route::get('terapias-planes/{terapiaPlan}/report', 'TerapiaPlanController@report');

    Route::get('terapias-ordenes', 'TerapiaOrdenController@index');
    Route::get('terapias-ordenes/{terapiaOrden}', 'TerapiaOrdenController@show');
    Route::put('terapias-ordenes/{terapiaOrden}', 'TerapiaOrdenController@update');
    Route::get('terapias-ordenes/{terapiaOrden}/report', 'TerapiaOrdenController@report');

    Route::apiResource('terapias-sesiones', 'TerapiaSesionController')->parameters([
        'terapias-sesiones' => 'terapiaSesion'
    ]);


});
