<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'soporte'], function () {
    Route::post('reprogramacion', 'ReprogramacionController@reprogramacion_cita');
    Route::get('common', 'CommonController@index');

    Route::group(['prefix' => 'solicitud'], function () {
        Route::get('filter', 'SolicitudController@filter');
        Route::get('form', 'SolicitudController@form');
        Route::get('search-paciente', 'SolicitudController@searchPaciente');
        Route::get('records', 'SolicitudController@records');
        Route::post('store', 'SolicitudController@store');
        Route::post('update', 'SolicitudController@update');
    });

    Route::resource('printers', PrinterController::class)->only([
        'index', 'store', 'update', 'destroy'
    ]);
    Route::group(['prefix' => 'printers'], function () {

        Route::post('print', 'PrinterController@print');
        Route::get('ticket-test', 'PrinterController@ticketTest');
        Route::get('test/{printer}', 'PrinterController@test');
        Route::get('printers', 'PrinterController@printers');
        Route::get('connections', 'PrinterController@connections');

        Route::get('form', 'PrinterController@form');

        // Route::get('records', 'PrinterController@records');
        // Route::post('', 'PrinterController@store');
        // Route::put('{printer}', 'PrinterController@update');
        // Route::delete('{printer}', 'PrinterController@destroy');


        Route::post('send/print', 'PrinterController@sendToPrint');

    });


    Route::get('catalogo/bienes-insumos', 'CatalogoBienInsumoController@index');
    Route::put('catalogo/bienes-insumos/{bienInsumo}/tipo-producto', 'CatalogoBienInsumoController@updateTipoProducto');

});
