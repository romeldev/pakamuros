<?php
Route::group(['prefix' => 'laboratorio/anato-patologica', 'namespace' => 'AnatomiaPatologica'], function () {
    Route::post('buscar-orden-servicio-fechas', 'OrdenAnatoPatologicaController@BuscarOrdenServicioPorFechas');
    Route::post('buscar-orden-servicio-fechas-comprobante', 'OrdenAnatoPatologicaController@BuscarOrdenServicioPorFechasComprobante');
    Route::post('buscar-detalle-orden', 'OrdenAnatoPatologicaController@BuscarDetalleOrdenAnatomiaPato');
    Route::post('buscar-resultado-orden', 'OrdenAnatoPatologicaController@BuscarPruebaTieneResultado');
    Route::post('buscar-comprobantes-por-nro-serie', 'OrdenAnatoPatologicaController@BuscarComprobantesPorNroSerie');
    Route::post('buscar-paciente-por-id', 'OrdenAnatoPatologicaController@searchPacientePorId');
    Route::post('buscar-detalles-recetas', 'OrdenAnatoPatologicaController@BuscarRecetasConCabeceraYdetalleSoloCpt');
    Route::post('listar-pruebas-select', 'OrdenAnatoPatologicaController@listarPruebas');
    Route::post('listar-tipos-financiamiento-farmacia', 'OrdenAnatoPatologicaController@listarTiposFinanciamientoFarmacia');
    Route::post('listar-registran-orden', 'OrdenAnatoPatologicaController@listarRegistranOrden');
    Route::post('listar-medico-solicita', 'OrdenAnatoPatologicaController@listarMedicoSolicita');
    Route::post('listar-tipos-numeracion-historia', 'OrdenAnatoPatologicaController@listarTiposNumeracionHistoria');
    Route::post('atenciones-selecionar-por-cuenta', 'OrdenAnatoPatologicaController@atencionesSelecionarPorCuenta');
    Route::post('registrar-orden', 'OrdenAnatoPatologicaController@registrarOrden');
});
