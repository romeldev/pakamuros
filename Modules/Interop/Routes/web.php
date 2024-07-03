<?php

Route::prefix('interop')->middleware('auth')->group(function() {
    Route::get('/test', 'InteropController@test');
    Route::put('/config/pkc', 'InteropController@saveConfigPkc');
    Route::put('/config/generate-token', 'InteropController@generateToken');
    Route::put('/config/token-estab', 'InteropController@saveTokenEstab');
});
