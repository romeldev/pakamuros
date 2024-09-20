<?php

use Illuminate\Http\Request;

Route::prefix('center')->group(function() {
    Route::get('atenciones/{atencion}/build-trama', 'AtencionController@buildTrama');
});