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
        'index',
        'store',
        'update',
        'destroy'
    ]);
    Route::group(['prefix' => 'printers'], function () {

        Route::post('print', 'PrinterController@print');
        Route::post('reconnect', 'PrinterController@reconnect');
        Route::post('shared-by-host', 'PrinterController@fetchSharedByHost');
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

    Route::get('auto-update', 'UpdateController@index')->name('system.update');
    Route::get('auto-update/branch', 'UpdateController@branch')->name('system.update.branch');
    Route::get('auto-update/pull/{branch}', 'UpdateController@pull')->name('system.update.pull');
    Route::get('auto-update/artisan/migrate', 'UpdateController@artisanMigrate')->name('system.update.artisan.migrate');
    Route::get('auto-update/artisan/migrate/tenant', 'UpdateController@artisanTenancyMigrate')->name('system.update.artisan.tenancy.migrate');
    Route::get('auto-update/artisan/clear', 'UpdateController@artisanClear')->name('system.update.artisan.clear');
    Route::get('auto-update/composer/install', 'UpdateController@composerInstall')->name('system.update.composer.install');
    Route::get('auto-update/keygen', 'UpdateController@keygen')->name('system.update.keygen');
    Route::get('auto-update/version', 'UpdateController@version')->name('system.update.version');
});
