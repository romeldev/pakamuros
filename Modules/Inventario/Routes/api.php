<?php

Route::group(['namespace' => 'Inventario', 'prefix' => 'inventario'], function () {
    Route::post('almacen/index', 'InvAlmacenController@index');
    Route::post('almacen/store', 'InvAlmacenController@store');
    Route::post('ubicacion/list-select', 'InvUbicacionController@listSelect');
    Route::post('ubicacion/store', 'InvUbicacionController@store');
    Route::post('responsable/index', 'InvResponsableAlmacenController@index');
});
