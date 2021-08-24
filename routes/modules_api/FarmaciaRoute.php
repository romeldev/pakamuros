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

// Peticiones asociadas a reportes
Route::group(['prefix' => 'farmacia/reportes', 'namespace' => 'Farmacia\Reportes'], function ()
{
    Route::post('consumo_cuenta/componentes', 'ConsumoCuentaController@componentes');
    Route::post('consumo_cuenta/atenciones/{nroCuenta}', 'ConsumoCuentaController@getListaAtenciones');
});

