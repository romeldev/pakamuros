<?php

Route::group(['prefix' => 'inventario'], function () {
    Route::get('prueba', 'CatalogoSIGAController@index');
});
