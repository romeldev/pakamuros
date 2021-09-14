<?php

Route::group(['prefix' => 'inventario'], function () {
    Route::get('prueba', 'CatalogoSIGAController@index');
    Route::group(['prefix' => 'almacen','middleware'=>'auth'], function () {
        Route::post('records', 'InvAlmacenController@records');
    });
});



