<?php

Route::prefix('firma')->group(function() {


    Route::post('process/token', 'FirmaController@processToken');


    Route::get('config', 'FirmaController@config');
    Route::post('param/{token}', 'FirmaController@param');
    Route::get('param/{token}', 'FirmaController@param'); // solo para pruebas
    Route::get('demo', 'FirmaController@demo'); // contenido a firmar
    Route::post('upload/{id}', 'FirmaController@upload');
    Route::get('download/{token}', 'FirmaController@download');


    Route::post('process/start', 'FirmaController@processStart');
    Route::post('process/ok', 'FirmaController@processOk');
    Route::post('process/cancel', 'FirmaController@processCancel');

});