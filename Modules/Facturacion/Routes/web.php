<?php

Route::group(['prefix' => 'facturacion'], function () {

    Route::get('common', 'CommonController@index');

    Route::apiResource('ordenes-servicio', 'OrdenServicioController')->parameters(['ordenes-servicio' => 'ordenServicio']);

    Route::get('ordenes-servicio/buscar/cuenta', 'OrdenServicioController@buscarCuenta');
    Route::get('ordenes-servicio/buscar/productos', 'OrdenServicioController@buscarProductos');
    Route::get('validate', 'FacturacionController@getValidate');

    Route::get('estado-cuenta', 'EstadoCuentaController@index');
    Route::get('estado-cuenta/cuenta', 'EstadoCuentaController@byAtencion');

    Route::post('alta-administrativa','AltaAdministrativaController@index');
    Route::post('cambio-financiamiento','CambioFuenteFinanciamientoController@cambiarFinanciamiento');

});
