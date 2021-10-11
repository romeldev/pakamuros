<?php

Route::group(['prefix' => 'almacen'], function () {
    Route::get('prueba', 'CatalogoSIGAController@index');

    Route::group(['prefix' => 'siga','middleware'=>'auth'], function () {
        Route::get('grupos', 'CatalogoSIGAController@grupos');
        Route::get('clases/{grupo_bien}', 'CatalogoSIGAController@clases');
        Route::get('familias/{grupo_bien}/{clase_bien}', 'CatalogoSIGAController@familias');
        Route::get('items/records', 'CatalogoSIGAController@records');
        Route::get('items/buscar/{grupo}/{clase}/{familia}', 'CatalogoSIGAController@items');
    });

    Route::group(['prefix' => 'almacen','middleware'=>'auth'], function () {
        Route::post('records', 'AlmacenController@records');
    });

    Route::group(['prefix' => 'inventarios','middleware'=>'auth'], function () {
        Route::get('filter', 'InventarioController@filter');
        Route::get('form-inv', 'InventarioController@formInvMeans');
        Route::get('records', 'InventarioController@records');
        Route::post('store', 'InventarioController@store');
    });
    Route::group(['prefix' => 'ingresos','middleware'=>'auth'], function () {
        Route::get('filter', 'IngresosController@filter');
        Route::get('form-bien', 'IngresosController@formBienMeans');
        Route::get('records', 'IngresosController@records');
        Route::post('detalle/store', 'IngresosController@store');
    });
});



