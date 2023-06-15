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

use Illuminate\Support\Facades\Route;

Route::prefix('cq')->group(function() {
    Route::get('common', 'CommonController@index');
    Route::prefix('salaoperacion/solicitud')->group(function() {
        Route::post('complicacion', 'SolicitudSOPController@complicacionStore');
        Route::post('consecuencia-notratam', 'SolicitudSOPController@consecuenciaNotratamStore');
        Route::get('records', 'SolicitudSOPController@records');
        Route::get('filter', 'SolicitudSOPController@filter');
        Route::get('print/{solicitud}', 'SolicitudSOPController@print');
    });
    Route::resource('salaoperacion/solicitud', SolicitudSOPController::class);
});
