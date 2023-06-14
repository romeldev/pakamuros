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
        Route::post('complicacion', 'SolicitudSalaOperacionController@complicacionStore');
        Route::post('consecuencia-notratam', 'SolicitudSalaOperacionController@consecuenciaNotratamStore');
        Route::get('records', 'SolicitudSalaOperacionController@records');
        Route::get('filter', 'SolicitudSalaOperacionController@filter');
        Route::get('print/{solicitud}', 'SolicitudSalaOperacionController@print');
        Route::get('/{solicitud}', 'SolicitudSalaOperacionController@show');
        Route::put('/{solicitud}', 'SolicitudSalaOperacionController@update');
        Route::post('/', 'SolicitudSalaOperacionController@store');
    });
});
