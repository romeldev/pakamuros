<?php

Route::group(['prefix' => 'inventario'], function () {
    Route::post('almacen/store', 'AlmacenController@store');
    Route::post('almacen/update', 'AlmacenController@update');
    Route::post('centro-costo/list-select', 'CentroCostoController@listSelect');
    Route::post('centro-costo/store', 'CentroCostoController@store');
    Route::post('responsable/index', 'ResponsableAlmacenController@index');
    Route::post('responsable/list-select', 'ResponsableAlmacenController@listSelect');
    Route::post('producto/index', 'ProductoController@index');
});
