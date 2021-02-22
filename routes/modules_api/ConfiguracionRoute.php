<?php
Route::group(['prefix' => 'configuracion', 'namespace' => 'Configuracion'], function () {
    Route::post('tipos-financiamiento/select', 'TiposFinanciamientoController@select');
});
