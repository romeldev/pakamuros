<?php
Route::group(['namespace' => 'Inventario', 'prefix' => 'inventario'], function () {
    Route::post('almacen/index', 'InvAlmacenController@index');
    Route::post('ubicacion/list-selet', 'InvUbicacionController@listSelect');
    Route::post('ubicacion/store', 'InvUbicacionController@store');
});
