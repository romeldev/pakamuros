<?php

Route::prefix('center')->group(function() {

    Route::get('trama-json/{atencion}/bundle', 'TramaJsonController@bundle');

    Route::get('firma/config', 'FirmaController@config');
    Route::post('firma/param', 'FirmaController@param');
    Route::get('firma/param', 'FirmaController@param');

    Route::get('firma/demo', 'FirmaController@demo'); // contenido a firmar

    Route::post('firma/upload/{id}', 'FirmaController@upload');

});