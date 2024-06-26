<?php
Route::prefix('interop')->middleware('auth')->group(function() {

    Route::put('/config-pkc', 'InteropController@saveConfigPkc');

    Route::post('/config', 'InteropController@saveConfig');
    Route::put('/config/{interop}', 'InteropController@updateConfig');
    Route::get('/config/{interop}/client-credential', 'InteropController@showClientCredential');

});
