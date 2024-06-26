<?php

Route::prefix('interop')
    ->middleware('auth')
    ->group(function() {

    Route::get('/test', 'InteropController@test');

    Route::put('/config/pkc', 'InteropController@saveConfigPkc');
    Route::put('/config/generate-token', 'InteropController@generateToken');

    // Route::post('/config', 'InteropController@saveConfig');
    // Route::put('/config/{interop}', 'InteropController@updateConfig');
    // Route::get('/config/{interop}/client-credential', 'InteropController@showClientCredential');

});
