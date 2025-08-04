<?php

Route::prefix('susalud')->group(function() {
    Route::post('/siteds/identifica-entidad', 'SitedsController@identificaEntidad');
    Route::post('/siteds/consulta-regafi', 'SitedsController@consultaRegafi');
    Route::post('/siteds/consulta-asegurado', 'SitedsController@consultaAsegurado');
    Route::post('/siteds/consulta-asegurado-codigo', 'SitedsController@consultaAseguradoCodigo');
    Route::post('/siteds/solicita-autorizacion', 'SitedsController@solicitaAutorizacion');
    Route::post('/siteds/registra-log', 'SitedsController@registraLog');
    Route::post('/siteds/consulta-catalogos', 'SitedsController@consultaCatalogos');



    Route::post('/acreditaciones/{acreditacion}/genera-autorizacion', 'AcreditacionController@generaAutorizacion');

});
