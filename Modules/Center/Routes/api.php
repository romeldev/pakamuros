<?php

use Illuminate\Http\Request;

Route::prefix('center')->group(function() {
    Route::get('atenciones/{atencion}/build-trama', 'AtencionController@buildTrama');


    Route::get('trama/{atencion}/patient', 'TramaFhirController@patient');
    Route::get('trama/{atencion}/practitioner', 'TramaFhirController@practitioner');
    Route::get('trama/{atencion}/encounter', 'TramaFhirController@encounter');
    Route::get('trama/{atencion}/condition', 'TramaFhirController@condition');
    Route::get('trama/{atencion}/service-request', 'TramaFhirController@serviceRequest');
    Route::get('trama/{atencion}/medication-request', 'TramaFhirController@medicationRequest');
    Route::get('trama/{atencion}/procedure', 'TramaFhirController@procedure');
    Route::get('trama/{atencion}/observation-sv', 'TramaFhirController@observationSv');
    Route::get('trama/{atencion}/observation-ac', 'TramaFhirController@observationAc');
    Route::get('trama/{atencion}/observation-ef', 'TramaFhirController@observationEf');
    Route::get('trama/{atencion}/bundle', 'TramaFhirController@bundle');


    Route::prefix('json')->group(function() {
        Route::get('trama/{atencion}/bundle', 'TramaJsonController@bundle');
    });

    Route::get('generate-new-fua', 'AtencionController@generateNewFua');


    Route::get('fuas-json/atenciones', 'FuaJsonController@atenciones');
    Route::get('fuas-json', 'FuaJsonController@index');
    Route::post('fuas-json/{fua}', 'FuaJsonController@store');
    Route::get('fuas-json/{fua}/trama', 'FuaJsonController@trama');
    Route::post('fuas-json/{fua}/send', 'FuaJsonController@send');
    Route::post('fuas-json/{fua}/check-status', 'FuaJsonController@checkStatus');

});