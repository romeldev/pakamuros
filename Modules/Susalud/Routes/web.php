<?php

Route::prefix('susalud')->group(function() {
    Route::get('/test', 'TestController');

    Route::get('common', 'CommonController@index');
    Route::get('buscar-pacientes', 'SusaludController@buscarPacientes');

    Route::apiResource('/iafas', 'IafasController')
        ->parameters(['iafas' => 'iafas']);

    Route::put('/iafas/{iafas}/convenio', 'IafasController@saveConvenio');

    Route::post('/consulta-regafi-asegurado', 'SusaludController@consultaAseguradoRegafi');
    Route::post('/consulta-regafi-paciente', 'SusaludController@consultaPacienteRegafi');

    Route::get('/acreditaciones', 'AcreditacionController@index');
    Route::get('/acreditaciones/{acreditacion}', 'AcreditacionController@show');
    Route::delete('/acreditaciones/{acreditacion}', 'AcreditacionController@destroy');
    Route::get('/acreditaciones/{acreditacion}/reporte', 'AcreditacionController@reporte');
    Route::post('/acreditaciones/{acreditacion}/genera-autorizacion', 'AcreditacionController@generaAutorizacion');
    Route::post('/acreditaciones/{acreditacion}/vincular-paciente', 'AcreditacionController@vincularPaciente');


    Route::post('/autorizacion/build-req-cod-from-aseg', 'AutorizacionController@buildReqCodFromAseg');
    Route::post('/autorizacion/build-req-sol-from-aseg', 'AutorizacionController@buildReqSolFromAseg');



    Route::post('/siteds/consulta-regafi', 'SitedsController@consultaRegafi');;
    Route::post('/siteds/consulta-asegurado', 'SitedsController@consultaAsegurado');
    Route::post('/siteds/consulta-asegurado-codigo', 'SitedsController@consultaAseguradoCodigo');
    Route::post('/siteds/solicita-autorizacion', 'SitedsController@solicitaAutorizacion');
    // Route::post('/siteds/registra-log', 'SitedsController@registraLog');
    // Route::post('/siteds/consulta-catalogos', 'SitedsController@consultaCatalogos');



    Route::get('/transacciones', 'TransaccionController@index');
    Route::get('/transacciones/{transaccion}', 'TransaccionController@show');


    Route::get('/acreditacion/{transaccion}', 'TransaccionController@show');


});
