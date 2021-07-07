<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function ()
{
    Route::post('saldo_almacen/componentes', 'FarmaciaReporteController@reporte_saldo_almacen_componentes');
});
