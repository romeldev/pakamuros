<?php
Route::group(['prefix' => 'hospitalizacion', 'namespace' => 'Reportes'], function ()
{
    // Reporte: Relacion de camas
    Route::post('/relacion_camas/index', 'RelacionCamasController@index');
});

Route::group(['prefix' => 'hospitalizacion/camas'], function ()
{
    Route::get('/index', 'CamasController@index');
    Route::get('/show/{id}', 'CamasController@show');
    Route::post('/store', 'CamasController@store');
    Route::post('/update/{id}', 'CamasController@update');
    Route::post('/destroy/{id}', 'CamasController@destroy');
    Route::get('/modal_data', 'CamasController@modal_data');
    Route::get('/list/{IdServicioPropietario}', 'CamasController@listado');
});

Route::group(['prefix' => 'hospitalizacion/enfermeria'], function ()
{
    Route::get('/index', 'EnfermeriaController@index');
    Route::get('/camas/{IdServicio}', 'EnfermeriaController@getCamas');
    Route::post('/listado', 'EnfermeriaController@listado');
    Route::post('/store', 'EnfermeriaController@store');

//    Route::get('/show/{id}', 'CamasController@show');
//    Route::post('/store', 'CamasController@store');
//    Route::post('/update/{id}', 'CamasController@update');
//    Route::post('/destroy/{id}', 'CamasController@destroy');
//    Route::get('/modal_data', 'CamasController@modal_data');
//    Route::get('/list/{IdServicioPropietario}', 'CamasController@listado');
});
