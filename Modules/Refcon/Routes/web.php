<?php

Route::prefix('refcon')->group(function() {
    
    Route::get('common', 'CommonController@index');
    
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
    Route::post('/referencias/{referencia}/consultar', 'ReferenciaController@consultar');
    Route::get('/referencias/buscar-cuenta/IdCuenta', 'ReferenciaController@buscarCuenta');

    Route::get('/solicitud/{atencion}', 'ReferenciaController@solicitud');

});
