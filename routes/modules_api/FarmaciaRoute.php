<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function () {
    // Componentes
    Route::post('/atencion/buscar', 'AtencionController@buscarPorPacienteId');
    Route::post('/atencion/descripcion_corta', 'AtencionController@descripcionCorta');
    Route::post('/paciente/descripcion_corta', 'PacienteController@descripcionCorta');

    // Reportes
    Route::post('saldo_almacen/componentes', 'FarmaciaReporteController@reporte_saldo_almacen_componentes');
    Route::post('consumo_paciente/componentes', 'FarmaciaReporteController@reporte_consumo_paciente_componentes');

});

// Peticiones asociadas a reporte: consumo por cuenta
Route::group(['prefix' => 'farmacia/reportes/consumo_cuenta', 'namespace' => 'Farmacia\Reportes'], function ()
{
    Route::post('componentes', 'ConsumoCuentaController@componentes');
    Route::post('atenciones/{nroCuenta}', 'ConsumoCuentaController@getListaAtenciones');
    Route::get('meses/{nroCuenta}', 'ConsumoCuentaController@relacionMesesPorCuenta');
    Route::get('tipos_financiamiento/{nroCuenta}', 'ConsumoCuentaController@tipoFinanciamientoPorCuenta');
});

// Peticiones asociadas a reporte: ICI / IDI mensual
Route::group(['prefix' => 'farmacia/reportes/ixi_mensual', 'namespace' => 'Farmacia\Reportes'], function ()
{
    Route::get('componentes', 'IxiMensualController@componentes');
    Route::get('buscar_por_periodo/{periodo}', 'IxiMensualController@buscarPorPeriodo');
    Route::get('indicadores/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@getIndicadores');
});

// Request associated to 'Reporte consumo total por mes farmacia'
Route::group(['prefix' => 'farmacia/reportes/consumo_total_mes_farmacia', 'namespace' => 'Farmacia\Reportes'], function ()
{
    Route::get('components', 'ReporteConsumoMensualizadoFarmaciaController@components');
});
