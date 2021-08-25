<?php

Route::group(['namespace' => 'Inventario','prefix' => 'inventario'], function () {
    Route::get('prueba', 'CatalogoSIGAController@index');
});
