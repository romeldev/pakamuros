<?php

Route::prefix('interop')->middleware('api.interop')->group(function () {
    Route::get('/test', 'InteropController@test');
});