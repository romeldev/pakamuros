<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function ()
{
    Route::get('reporte/ici_diario', 'FarmaciaReporteController@reporte_ici_diario');
    Route::get('reporte/ici_mensual', 'FarmaciaReporteController@reporte_ici_mensual');
    Route::get('reporte/saldo_almacen', 'FarmaciaReporteController@reporte_saldo_almacen');
    Route::get('reporte/consumo_paciente', 'FarmaciaReporteController@reporte_consumo_paciente_pdf');
    Route::get('reporte/consumo_paciente_mensual', 'FarmaciaReporteController@reporte_consumo_paciente_mensual_pdf');
});
