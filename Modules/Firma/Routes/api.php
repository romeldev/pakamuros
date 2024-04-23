<?php

use Illuminate\Http\Request;

Route::prefix('firma')->group(function() {
    
    Route::post('/orden', 'ApiFirmaController@ordenFirmar');

    Route::get('/bajar/{id}', 'ApiFirmaController@bajar');

    Route::post('/subir/{id}', 'ApiFirmaController@subir');

    Route::post('/error/{id}', 'ApiFirmaController@error');

});
