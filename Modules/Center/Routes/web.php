<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('center')->middleware('auth')->group(function() {
    Route::get('/tramas-json/atenciones', 'TramaJsonController@atenciones');
    Route::post('/tramas-json/{atencion}/send', 'TramaJsonController@send');
    Route::get('/tramas-json/{atencion}/show', 'TramaJsonController@show');
});
