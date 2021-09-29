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

    Route::group(['prefix' => 'inventario','middleware'=>'auth'], function () {
        Route::get('filter', 'InventarioController@filter');
        Route::get('records', 'InventarioController@records');
        Route::post('detalle/store', 'InventarioController@store');
    });
    Route::group(['prefix' => 'inventario','middleware'=>'auth'], function () {
        Route::get('filter', 'InventarioController@filter');
        Route::get('records', 'InventarioController@records');
        Route::post('detalle/store', 'InventarioController@store');
    });
});



