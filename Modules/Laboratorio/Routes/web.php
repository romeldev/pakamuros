<?php

Route::group(['prefix' => 'laboratorio', 'middleware' => 'auth'], function () {

    Route::group(['prefix' => 'reports', 'namespace' => 'Reports'], function () {

        Route::group(['prefix' => 'produccion/servicio'], function () {
            Route::get('filter', 'ProductionPerServiceController@filter');
            Route::get('records', 'ProductionPerServiceController@records');
            Route::get('excel', 'ProductionPerServiceController@excel');
        });

        Route::get('consolidado-mensual-by-paciente', 'ConsolidadoMensualController@ConsolidadoExamenesPaciente');
        Route::get('consumo_cuenta', 'ConsumoCuenta@ConsumoCuenta');
    });
    Route::get('buscar/caja-comprobante', 'LaboratorioController@BuscarComprobantesPorNroSerie');
    Route::get('activity-log/orden/records', 'LaboratorioController@ActivityInOrden');
    Route::get('pruebas/resultados-previos', 'PruebaController@getResultadosPrevios');
    Route::post('reporte/filtro-atenciones-paciente', 'LaboratorioController@filtroAtencionesporPaciente');
});
