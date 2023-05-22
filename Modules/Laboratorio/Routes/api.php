<?php


Route::middleware(['auth:sanctum'])->group(function () {
    Route::group(['prefix' => 'laboratorio'], function () {
        Route::get('reporte/last-eight-week', 'LaboratorioController@lastEightWeekReport');
        Route::post('reporte/meses-cuentas', 'Reports\ConsumoCuenta@MesesCuenta');
        Route::post('reportes/consumo_cuenta/componentes', 'Reports\ConsumoCuenta@componentes');
        Route::post('atencion/buscar', 'Reports\ConsumoCuenta@buscarPorPacienteId');

    });
});

Route::middleware(['auth:sanctum'])->group(function () {
Route::post('laboratorio/interfazado/store', 'InterfazadoController@store');
Route::post('interfazado/update', 'InterfazadoController@update');

});
