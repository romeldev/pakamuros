<?php

Route::group(['prefix' => 'hospitalizacion'], function () {

    Route::get('common', 'CommonController@index');

    Route::group(['prefix' => 'reporte', 'namespace' => 'Reportes'], function () {
        Route::get('exportarexcel', 'ReporteHospiEmergenciaController@exportarexcel');
        Route::get('exportarexcelhosp', 'ReporteHospiEmergenciaController@exportarexcelHosp');
        Route::get('relacion_camas', 'RelacionCamasController@reporte');
        Route::get('cuentas_sin_codigo_prestacion/pdf', 'CuentasSinCodigoPrestacionController@pdf');
        Route::get('emergencia_hospitalizacion_diaria/pdf', 'EmergenciaHospitalizacionDiariaController@pdf');

        Route::group(['prefix' => 'ingresos'], function () {
            Route::get('filter', 'IngresosController@filter');
            Route::get('records', 'IngresosController@records');
            Route::get('{type}', 'IngresosController@download');
        });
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
        Route::put('{solicitud}', 'SolicitudController@update');
        Route::delete('{solicitud}', 'SolicitudController@destroy');
        Route::get('print/{orden}', 'SolicitudController@print')->middleware('auth');
        // Peticiones asociadas a reporte notas salida por
    });

    Route::get('test', 'ZebraPrinterController@test');
});
