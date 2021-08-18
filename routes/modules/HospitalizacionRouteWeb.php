<?php
Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Hospitalizacion\Reportes'], function ()
{
    Route::get('reporte/relacion_camas', 'RelacionCamasController@reporte');
    Route::get('reporte/cuentas_sin_codigo_prestacion/compilar', 'CuentasSinCodigoPrestacionController@compilar');
    Route::get('reporte/cuentas_sin_codigo_prestacion/visualizar', 'CuentasSinCodigoPrestacionController@visualizar');
});
