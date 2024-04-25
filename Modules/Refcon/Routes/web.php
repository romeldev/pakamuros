<?php

Route::prefix('refcon')->group(function() {
    
    Route::get('common', 'CommonController@index');

    Route::get('/consulta-referencia', 'RefconController@consultaReferencia');
    
    Route::post('buscar-paciente', 'RefconController@buscarPaciente');
    Route::get('buscar-responsable', 'RefconController@buscarResponsable');
    Route::get('buscar-diagnosticos', 'RefconController@buscarDiagnosticos');
    Route::get('buscar-medicamentos', 'RefconController@buscarMedicamentos');
    Route::get('buscar-procedimientos', 'RefconController@buscarProcedimientos');
    Route::get('buscar-diagnosticos/{ciex}/refcon', 'RefconController@buscarDiagnosticoCiex');

    Route::get('consultar', 'ReferenciaController@consultar');


    Route::apiResource('/referencias', 'ReferenciaController');

    Route::get('/referencias/{id}/reporte', 'ReferenciaController@reporte');
    Route::post('/referencias/{referencia}/enviar', 'ReferenciaController@enviar');
    Route::post('/referencias/{referencia}/estado-referencia', 'ReferenciaController@estadoReferencia');
    Route::get('/referencias/buscar/cuenta', 'ReferenciaController@buscarCuenta');
    Route::get('/referencias/{referencia}/trama', 'ReferenciaController@trama');
    Route::get('/referencias/{referencia}/reporte', 'ReferenciaController@reporte');

    // Route::get('/referencias/consulta/referencia', 'ReferenciaController@consultaReferencia');


    Route::get('/solicitud/{atencion}', 'ReferenciaController@solicitud');


    Route::apiResource('/contrareferencias', 'ContrareferenciaController');
    Route::put('/contrareferencias/{contrareferencia}/enviar', 'ContrareferenciaController@enviar');
    Route::get('/contrareferencias/buscar/cuenta', 'ContrareferenciaController@buscarCuenta');
    Route::get('/contrareferencias/buscar/referencia', 'ContrareferenciaController@buscarReferencia');
    Route::get('/contrareferencias/{contrareferencia}/hoja', 'ContrareferenciaController@hoja');

});
