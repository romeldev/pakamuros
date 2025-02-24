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

Route::prefix('anatopatologia')->group(function() {
    Route::get('/', 'AnatoPatologiaController@index');
    Route::get('common', 'CommonController@index');

    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::apiResource('solicitudes', 'SolicitudesController')->parameters([
        'solicitudes' => 'solicitude'
    ]);
    Route::get('solicitudes/{solicitude}/solicitudBiopsia', 'SolicitudesController@solicitudBiopsia');
    Route::get('solicitudes/{solicitude}/solicitudCitologia', 'SolicitudesController@solicitudCitologia');
    Route::get('solicitudes/{solicitude}/solicitudCervico', 'SolicitudesController@solicitudCervico');
    // Route::apiResource('atenciones/{atencion}/solicitudes', 'SolicitudesController')->parameters([
    //     'solicitudes' => 'solicitudes']);
});
