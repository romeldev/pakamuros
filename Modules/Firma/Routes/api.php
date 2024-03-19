<?php

use Illuminate\Http\Request;

Route::prefix('firma')->group(function() {
    
    Route::post('/ordenes', 'OrdenController@store');
    
    Route::get('/ordenes/{id}', 'OrdenController@urlData');
    Route::get('/ordenes/{id}/bajar', 'OrdenController@bajar')->middleware('auth.firma');
    Route::post('/ordenes/{id}/subir', 'OrdenController@subir')->middleware('auth.firma');
    Route::post('/ordenes/{id}/error', 'OrdenController@error');
});
