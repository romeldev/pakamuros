<?php

Route::group(['prefix' => 'hospitalizacion'], function () {

    Route::get('common', 'CommonController@index');

    Route::group(['namespace' => 'Reportes'], function () {
        Route::get('reporte/relacion_camas', 'RelacionCamasController@reporte');
        Route::get('reporte/cuentas_sin_codigo_prestacion/pdf', 'CuentasSinCodigoPrestacionController@pdf');
        Route::get('reporte/emergencia_hospitalizacion_diaria/pdf', 'EmergenciaHospitalizacionDiariaController@pdf');
    });

    Route::group(['prefix' => 'admision'], function () {
        Route::get('filter', 'AdmisionController@filter');
        Route::get('records', 'AdmisionController@records');
        Route::get('{type}', 'AdmisionController@download');
        Route::get('print/{atencion}', 'ZebraPrinterController@print')->middleware('auth');
        // Peticiones asociadas a reporte notas salida por
    });
    Route::group(['prefix' => 'solicitud'], function () {
        Route::get('filter', 'SolicitudController@filter');
        Route::get('records', 'SolicitudController@records');
        Route::post('/', 'SolicitudController@store');
        Route::get('print/{orden}', 'SolicitudController@print')->middleware('auth');
        // Peticiones asociadas a reporte notas salida por
    });

    Route::get('test', 'ZebraPrinterController@test');
});
