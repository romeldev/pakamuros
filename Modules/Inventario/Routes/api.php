<?php

Route::group(['namespace' => 'Inventario', 'prefix' => 'inventario'], function () {
    Route::post('almacen/index', 'InvAlmacenController@index');
    Route::post('almacen/store', 'InvAlmacenController@store');
    Route::post('almacen/update', 'InvAlmacenController@update');
    Route::post('centro-costo/list-select', 'InvCentroCostoController@listSelect');
    Route::post('centro-costo/store', 'InvCentroCostoController@store');
    Route::post('responsable/index', 'InvResponsableAlmacenController@index');
    Route::post('responsable/list-select', 'InvResponsableAlmacenController@listSelect');
    Route::post('producto/index', 'InvProductoController@index');

});
