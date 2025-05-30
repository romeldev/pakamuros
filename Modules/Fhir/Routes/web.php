<?php

use Illuminate\Support\Facades\Route;

Route::prefix('fhir')->group(function() {
    Route::get('/', 'FhirController@index');

    Route::get('/renhice/atenciones', 'RenhiceAtencionController@index');
    Route::get('/renhice/atenciones/{atencion}/build', 'RenhiceAtencionController@build');
    Route::post('/renhice/atenciones/{atencion}/register', 'RenhiceAtencionController@register');
    Route::post('/renhice/atenciones/{atencion}/send', 'RenhiceAtencionController@send');
    Route::get('/renhice/documents', 'RenhiceAtencionController@documents');
    Route::get('/renhice/ips/{idBundle}', 'RenhiceAtencionController@ips');

    Route::get('/consentimientos/paciente/{paciente}', 'ConsentimientoController@getPaciente');
    Route::post('/consentimientos', 'ConsentimientoController@store');
    Route::get('/consentimientos/{consentimiento}', 'ConsentimientoController@show');

});
