<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['prefix' => 'ce'], function () {

    Route::get('common', 'CommonController@index');

    // ATENCIONES
    Route::group(['prefix' => 'atencion'], function () {

        // ATENCIONES ODONTOLOGICAS - CONSULTA EXTERNA
        Route::group(['prefix' => 'odonto'], function () {
            Route::post('', 'AtencionOdontologicaController@store');
            Route::get('filter', 'AtencionOdontologicaController@filter');
            Route::get('records', 'AtencionOdontologicaController@records');
            Route::get('print', 'AtencionOdontologicaController@print');
            Route::get('{type}', 'AtencionOdontologicaController@download');
        });

    });
});
