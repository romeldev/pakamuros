<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function ()
{
    Route::get('reporte/ici_diario', 'FarmaciaReporteController@reporte_ici_diario');
    Route::get('reporte/ici_mensual', 'FarmaciaReporteController@reporte_ici_mensual');
    Route::get('reporte/saldo_almacen', 'FarmaciaReporteController@reporte_saldo_almacen');
    Route::get('reporte/consumo_paciente', 'FarmaciaReporteController@reporte_consumo_paciente_pdf');
});

// Peticiones asociadas a reportes
Route::group(['prefix' => 'farmacia/reportes', 'namespace' => 'Farmacia\Reportes'], function ()
{
    Route::get('consumo_cuenta', 'ConsumoCuentaController@pdf');
});

// Peticiones asociadas a reporte IXI Mensual (Requiere usuario logueado)
Route::group(['prefix' => 'farmacia/reportes/ixi_mensual', 'namespace' => 'Farmacia\Reportes'], function ()
{
    Route::get('excel_all/{periodo}', 'IxiMensualController@excel_all');
    Route::get('excel/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@excel');
    Route::get('pdf/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@pdf');
    Route::post('autorizar/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@autorizar');
});
