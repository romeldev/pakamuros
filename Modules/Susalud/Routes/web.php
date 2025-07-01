<?php

Route::prefix('susalud')->group(function() {
    Route::get('/test', 'TestController');

    Route::get('common', 'CommonController@index');

    Route::get('/acreditaciones', 'AcreditacionController@index');
    Route::post('/siteds/consulta-seguros', 'SitedsController@consultaSeguros');
    Route::post('/siteds/consulta-asegurado', 'SitedsController@consultaAsegurado');
    Route::post('/siteds/consulta-asegurado-codigo', 'SitedsController@consultaAseguradoCodigo');
    Route::post('/siteds/solicita-autorizacion', 'SitedsController@solicitaAutorizacion');
    // Route::post('/siteds/registra-log', 'SitedsController@registraLog');
    // Route::post('/siteds/consulta-catalogos', 'SitedsController@consultaCatalogos');
});
