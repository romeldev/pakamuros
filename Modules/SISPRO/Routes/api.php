<?php

use App\SIGH\Models\Common\Receta;
use Illuminate\Http\Request;

Route::middleware('auth:api')->get('/sispro', function (Request $request) {
    return $request->user();
});

Route::get('/sispro/actualiza-despacho-receta-fua', function(Request $request) {
    return Receta::find($request->IdReceta);
});



Route::prefix('sis')->middleware('auth:sanctum')->group(function() {

    // common
    Route::get('common', 'CommonController@index');


    // periodos
    Route::apiResource('periodos', 'PeriodoController')
        ->parameters(['periodos' => 'periodo'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::put('periodos/{periodo}/abrir', 'PeriodoController@abrir');
    Route::put('periodos/{periodo}/cerrar', 'PeriodoController@cerrar');
    Route::put('periodos/{periodo}/reapertura', 'PeriodoController@reapertura');

    // paquetes
    Route::apiResource('paquetes', 'PaqueteController');
    Route::post('paquetes/{paquete}/enviar', 'PaqueteController@enviar');
    Route::post('paquetes/{paquete}/consultar', 'PaqueteController@consultar');
    Route::post('paquetes/{paquete}/download-zip', 'PaqueteController@downloadZip');
    Route::post('paquetes/{paquete}/generate-zip', 'PaqueteController@generateZip');
    Route::get('paquetes/{paquete}/consultar-observaciones-oc', 'PaqueteController@consultarObservacionesOc');
    Route::get('paquetes/{paquete}/observaciones-trama', 'PaqueteController@observacionesTrama');

    // fuas
    Route::get('fuas/buscar/atenciones', 'FuaController@buscarAtenciones');
    Route::get('fuas/build/data', 'FuaController@buildData');
    Route::apiResource('fuas', 'FuaController');
    Route::get('fuas/{fua}/pdf', 'FuaController@pdf');
    Route::get('fuas/{fua}/sync', 'FuaController@sync');
    Route::get('fuas/listado/pendientes-envio', 'FuaController@listadoPendientesEnvio');
});