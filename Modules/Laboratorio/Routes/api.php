<?php

Route::group(['prefix' => 'laboratorio'], function () {
    Route::get('reporte/last-eight-week', 'LaboratorioController@lastEightWeekReport');
    Route::post('reporte/meses-cuentas', 'Reports\ConsumoCuenta@MesesCuenta');
});
