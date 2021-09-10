<?php

Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Reportes'], function () {
    Route::get('reporte/relacion_camas', 'RelacionCamasController@reporte');
    Route::get('reporte/cuentas_sin_codigo_prestacion/pdf', 'CuentasSinCodigoPrestacionController@pdf');
});
