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

Route::prefix('sis')->middleware('auth')->group(function() {
    // Route::get('/', 'SISController@index');

    Route::get('common', 'CommonController@index');

    Route::get('fuas/buscar/atenciones', 'FuaController@buscarAtenciones');
    Route::get('fuas/build/data', 'FuaController@buildData');
    Route::apiResource('fuas', 'FuaController');

    Route::get('fuas/{fua}/pdf', 'FuaController@pdf');
    Route::get('fuas/{fua}/sync', 'FuaController@sync');


    Route::get('fuas/listado/pendientes-envio', 'FuaController@listadoPendientesEnvio');


    Route::apiResource('paquetes', 'PaqueteController');
    Route::post('paquetes/{paquete}/enviar', 'PaqueteController@enviar');
    Route::post('paquetes/{paquete}/consultar', 'PaqueteController@consultar');
    Route::post('paquetes/{paquete}/download-zip', 'PaqueteController@downloadZip');
    Route::post('paquetes/{paquete}/generate-zip', 'PaqueteController@generateZip');
    Route::get('paquetes/{paquete}/consultar-observaciones-oc', 'PaqueteController@consultarObservacionesOc');
    Route::get('paquetes/{paquete}/observaciones-trama', 'PaqueteController@observacionesTrama');



    Route::get('fuas/{fua}/report', 'FuaController@report');

    Route::view('fua/reporte', 'sispro::reports.hoja_fua');


    Route::apiResource('fua-resumenes', 'FuaResumenController')->parameters([
        'fua-resumenes' => 'fuaResumen'
    ])->only(['show']);


    Route::apiResource('periodos', 'PeriodoController')
        ->parameters(['periodos' => 'periodo'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::put('periodos/{periodo}/abrir', 'PeriodoController@abrir');
    Route::put('periodos/{periodo}/cerrar', 'PeriodoController@cerrar');
    Route::put('periodos/{periodo}/reapertura', 'PeriodoController@reapertura');

    Route::apiResource('fuas-observaciones', 'FuaObservacionController')
        ->parameters(['fuas-observaciones' => 'fuaObservacion']);


    Route::get('sync-catalogo', 'SyncCatalogoController@index');
    Route::put('sync-catalogo/{syncCatalogo}/sync', 'SyncCatalogoController@sync');


    Route::get('masivo/buzon', 'MasivoController@buzon');

    Route::get('masivo/buzon/item', 'MasivoController@item');

    Route::get('config-fua', 'SisController@configFua');
    Route::post('config-fua', 'SisController@saveConfigFua');
});
