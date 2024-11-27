<?php


Route::prefix('reporte')->group(function() {
    Route::post('/catpre', 'ReporteController@catpre');

    Route::get('/receta-farmacia/{id}', 'RecetaFarmaciaController');
    
    // Route::get('/receta/{receta}/indicaciones', 'RecetaController');
});
