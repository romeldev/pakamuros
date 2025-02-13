<?php


Route::prefix('facturacion')->middleware('auth:sanctum')->group(function() {

    Route::get('common', 'CommonController@index');

    Route::apiResource('valorizaciones', 'ValorizacionController')
        ->parameters(['valorizaciones' => 'valorizacion']);

    Route::get('valorizaciones/buscar/productos', 'ValorizacionController@buscarProductos');
    Route::post('valorizaciones/calculate/recurso', 'ValorizacionController@calculateRecurso');
});