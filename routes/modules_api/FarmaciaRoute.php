<?php
Route::group(['prefix' => 'farmacia', 'namespace' => 'Farmacia'], function ()
{
    // Componentes
    Route::post('/atencion/buscar', 'AtencionController@buscarPorPacienteId');
    Route::post('/atencion/descripcion_corta', 'AtencionController@descripcionCorta');
    Route::post('/paciente/descripcion_corta', 'PacienteController@descripcionCorta');

    // Reportes
    Route::post('saldo_almacen/componentes', 'FarmaciaReporteController@reporte_saldo_almacen_componentes');
    Route::post('consumo_paciente/componentes', 'FarmaciaReporteController@reporte_consumo_paciente_componentes');
    Route::post('consumo_cuenta/componentes', 'FarmaciaReporteController@reporte_consumo_cuenta_componentes');

});
