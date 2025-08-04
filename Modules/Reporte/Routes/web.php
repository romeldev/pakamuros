<?php


Route::prefix('reporte')->group(function() {
    Route::post('/catpre', 'ReporteController@catpre');

    Route::get('/receta-medicamentos/{receta}', 'ReporteController@recetaMedicamentos');
    Route::get('/receta-indicaciones/{receta}', 'ReporteController@recetaIndicaciones');
    Route::get('/formato-ce/{atencion}', 'ReporteController@formatoCe');


    Route::get('/hoja-contrareferencia/{contrareferencia}', 'ReporteController@hojaContrareferencia');
    Route::get('/solicitud-sop/{solicitud}', 'ReporteController@solicitudSop');
    Route::get('/solicitud-hosp/{solicitud}', 'ReporteController@solicitudHosp');

    Route::get('/hoja-referencia/{referencia}', 'ReporteController@hojaReferencia');
    Route::get('/acreditacion-susalud/{referencia}', 'ReporteController@acreditacionSusalud');

    Route::get('/hoja-his/{programacion}', 'ReporteController@hojaHis');

});
