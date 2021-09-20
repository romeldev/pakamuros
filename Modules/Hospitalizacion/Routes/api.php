<?php
Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Reportes'], function ()
{
    // Reporte: Relacion de camas
    Route::post('/relacion_camas/index', 'RelacionCamasController@index');
});

Route::group(['prefix' => 'hospitalizacion/camas'], function ()
{
    Route::get('/index', 'CamasController@index');
    Route::get('/list/{IdServicioPropietario}', 'CamasController@listado');
});
