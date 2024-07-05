<?php


Route::prefix('reporte')->middleware('auth')->group(function() {
    Route::post('/catpre', 'ReporteController@catpre');

    Route::get('/sem/emergencias', 'SemController@emergencias');
});
