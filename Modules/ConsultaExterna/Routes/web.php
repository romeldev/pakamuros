<?php

Route::group(['prefix' => 'ce'], function () {

    Route::get('common', 'CommonController@index');

    // ATENCIONES
    Route::group(['prefix' => 'atencion', 'namespace' => 'Odonto'], function () {

        // ATENCIONES ODONTOLOGICAS - CONSULTA EXTERNA
        Route::group(['prefix' => 'odonto'], function () {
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
    });

<<<<<<< HEAD

    Route::apiResource('triajes', 'TriajeController');
    Route::get('triajes/buscar/atencion', 'TriajeController@buscarAtencion');
=======
    Route::apiResource('triajes', 'TriajeController');
    Route::get('triajes/buscar/atencion-cuenta', 'TriajeController@buscarAtencionCuenta');
    Route::get('triajes/buscar/atencion-paciente/{paciente}', 'TriajeController@buscarAtencionPaciente');
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
});
