<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function ()
{
    Route::get('reporte/ici_diario', 'FarmaciaReporteController@reporte_ici_diario');
});
