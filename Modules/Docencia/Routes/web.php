<?php

use Illuminate\Support\Facades\Route;

Route::prefix('docencia')->group(function() {
    //Route::get('/', 'DocenciaController@index');
    Route::get('/common', 'CommonController@index');
    Route::apiResource('/consentimiento', 'ConsentimientoController')->parameters([
        'consentimiento' => 'consentimiento'
    ]);
    Route::get('/consentimiento/print/{consentimiento}', 'ConsentimientoController@print');
    Route::get('/consentimiento-atencion', 'ConsentimientoController@buscarPorAtencion');
    Route::get('/representante-paciente', 'ConsentimientoController@buscarRepresentante');

    Route::put('/consentimiento/{consentimiento}/revocar', 'ConsentimientoController@revocar');

    Route::apiResource('/tipo-consentimiento', 'TipoConsentimientoController')->parameters([
        'tipoConsentimiento' => 'tipoConsentimiento'
    ]);
});

