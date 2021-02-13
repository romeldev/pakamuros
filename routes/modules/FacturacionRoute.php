<?php
Route::prefix('facturacion')->group( function () {

    Route::name('facturacion.')->group( function () {

        Route::get('obtener', 'Facturacion\IntegracionFacturacionController@sendOneToApi');
        Route::get('all', 'Facturacion\IntegracionFacturacionController@sendAllToApiPending');
    });
});
