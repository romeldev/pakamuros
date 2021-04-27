<?php
Route::group(['prefix' => 'laboratorio/anato-patologica', 'namespace' => 'AnatomiaPatologica'], function () {
    Route::post('buscar-orden-servicio-fechas', 'OrdenAnatoPatologicaController@BuscarOrdenServicioPorFechas');
    Route::post('buscar-orden-servicio-fechas-comprobante', 'OrdenAnatoPatologicaController@BuscarOrdenServicioPorFechasComprobante');
    Route::post('buscar-detalle-orden', 'OrdenAnatoPatologicaController@BuscarDetalleOrdenAnatomiaPato');
    Route::post('buscar-resultado-orden', 'OrdenAnatoPatologicaController@BuscarPruebaTieneResultado');
    Route::post('listar-pruebas-select', 'OrdenAnatoPatologicaController@listarPruebas');
});
