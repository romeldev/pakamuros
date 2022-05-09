<?php

Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Reportes'], function () {
    Route::get('reporte/relacion_camas', 'RelacionCamasController@reporte');
    Route::get('reporte/cuentas_sin_codigo_prestacion/pdf', 'CuentasSinCodigoPrestacionController@pdf');
    Route::get('reporte/emergencia_hospitalizacion_diaria/pdf', 'EmergenciaHospitalizacionDiariaController@pdf');
});
Route::group(['prefix' => 'hospitalizacion'], function () {
    Route::get('test', 'ZebraPrinterController@test');
});
