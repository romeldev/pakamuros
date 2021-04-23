<?php
Route::group(['prefix' => 'laboratorio/anato-patologica', 'namespace' => 'AnatomiaPatologica'], function () {
    Route::post('buscar-orden-servicio-fechas', 'OrdenAnatoPatologicaController@BuscarOrdenServicioPorFechas');
    Route::post('buscar-orden-servicio-fechas-comprobante', 'OrdenAnatoPatologicaController@BuscarOrdenServicioPorFechasComprobante');
});
