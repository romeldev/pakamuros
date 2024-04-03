<?php

Route::group(['prefix' => 'facturacion'], function () {

    Route::get('common', 'CommonController@index');

    Route::apiResource('ordenes-servicio', 'OrdenServicioController')->parameters(['ordenes-servicio' => 'ordenServicio']);

    Route::get('ordenes-servicio/buscar/cuenta', 'OrdenServicioController@buscarCuenta');
    Route::get('ordenes-servicio/buscar/productos', 'OrdenServicioController@buscarProductos');
    Route::get('validate', 'FacturacionController@getValidate');

});
