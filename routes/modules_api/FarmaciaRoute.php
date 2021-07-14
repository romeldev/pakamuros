<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function ()
{
    Route::post('saldo_almacen/componentes', 'FarmaciaReporteController@reporte_saldo_almacen_componentes');
    Route::post('consumo_paciente/componentes', 'FarmaciaReporteController@reporte_consumo_paciente_componentes');
});
