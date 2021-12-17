<?php

Route::group(['prefix' => 'soporte'], function () {
    Route::post('reprogramacion', 'ReprogramacionController@reprogramacion_cita');

    Route::group(['prefix' => 'solicitud'], function () {
        Route::get('filter', 'SolicitudController@filter');
        Route::get('form', 'SolicitudController@form');
        Route::get('search-paciente', 'SolicitudController@searchPaciente');
        Route::get('records', 'SolicitudController@records');
        Route::post('store', 'SolicitudController@store');
        Route::post('update', 'SolicitudController@update');
    });
});
