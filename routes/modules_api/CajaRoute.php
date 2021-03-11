<?php
Route::group(['prefix' => 'caja', 'namespace' => 'Caja'], function () {
    Route::post('buscar-comprobante', 'CajaController@buscarComprobante');
    Route::post('caja-aperturada', 'CajaController@getCajaAperturada');
    Route::post('registrar-notacredito', 'CajaController@registrarNotaCredito');
    Route::post('cajeros', 'ReporteCajaController@cajeros');
    Route::post('cajas', 'ReporteCajaController@cajas');
    Route::post('reportes/cajero', 'ReporteCajaController@reportes');
    Route::post('reportes/caja', 'ReporteCajaController@reportesCajaDiario');
});
