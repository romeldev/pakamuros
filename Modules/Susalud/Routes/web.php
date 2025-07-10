<?php

Route::prefix('susalud')->group(function() {
    Route::get('/test', 'TestController');

    Route::get('common', 'CommonController@index');

    Route::apiResource('/iafas', 'IafasController')
        ->parameters(['iafas' => 'iafas']);

    Route::post('/consulta-paciente-regafi', 'SusaludController@consultaPacienteRegafi');

    Route::get('/acreditaciones', 'AcreditacionController@index');
    Route::get('/acreditaciones/{acreditacion}/reporte', 'AcreditacionController@reporte');
    Route::post('/siteds/consulta-regafi', 'SitedsController@consultaRegafi');;
    Route::post('/siteds/consulta-asegurado', 'SitedsController@consultaAsegurado');
    Route::post('/siteds/consulta-asegurado-codigo', 'SitedsController@consultaAseguradoCodigo');
    Route::post('/siteds/solicita-autorizacion', 'SitedsController@solicitaAutorizacion');
    // Route::post('/siteds/registra-log', 'SitedsController@registraLog');
    // Route::post('/siteds/consulta-catalogos', 'SitedsController@consultaCatalogos');
});
