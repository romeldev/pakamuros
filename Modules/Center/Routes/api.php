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

});