<?php


Route::prefix('reporte')->group(function() {
    Route::post('/catpre', 'ReporteController@catpre');
});
