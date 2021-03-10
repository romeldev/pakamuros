<?php
Route::group(['prefix' => 'caja', 'namespace' => 'Caja'], function () {
    Route::post('buscar-comprobante', 'CajaController@buscarComprobante');
    Route::post('caja-aperturada', 'CajaController@getCajaAperturada');
    Route::post('registrar-notacredito', 'CajaController@registrarNotaCredito');
    Route::post('cajeros', 'ReporteCajaController@cajeros');
    Route::post('reportes', 'ReporteCajaController@reportes');
});
