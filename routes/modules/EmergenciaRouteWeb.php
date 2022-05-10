<?php
Route::group(['prefix' => 'emergencia', 'namespace' => 'Emergencia'], function () {
    Route::get('orden_medica/pdf/{atencion}/{fecha}', 'OrdenMedicaController@pdf');
    Route::get('print/{atencion}', 'ZebraPrinterController@print');

    Route::group(['prefix' => 'admision'], function () {
        Route::get('filter', 'AdmisionController@filter');
        Route::get('records', 'AdmisionController@records');
        Route::get('{type}', 'AdmisionController@download');
        // Peticiones asociadas a reporte notas salida por
    });
});
