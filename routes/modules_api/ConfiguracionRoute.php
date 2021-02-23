<?php
Route::group(['prefix' => 'configuracion', 'namespace' => 'Configuracion'], function () {
    Route::post('tipos-financiamiento/select', 'TiposFinanciamientoController@select');
    Route::post('catalogo-servicio/migrar', 'FactCatalogoServicioController@migrar');
});
