<?php

Route::prefix('refcon')->group(function() {
    
    Route::get('common', 'CommonController@index');
    
    Route::post('buscar-paciente', 'RefconController@buscarPaciente');

    Route::get('consultar', 'ReferenciaController@consultar');


    Route::apiResource('/referencias', 'ReferenciaController@index');

    Route::get('/referencias/{id}/reporte', 'ReferenciaController@reporte');

    Route::get('/solicitud/{atencion}', 'ReferenciaController@solicitud');
});
