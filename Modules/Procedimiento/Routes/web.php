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

Route::prefix('procedimiento')->group(function() {
    
    //Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);
    Route::apiResource('ordenes', 'AtencionController')->parameters(['ordenes' => 'orden']);
    Route::delete('ordenes/{orden}/egreso', 'AtencionController@deleteEgreso');
    Route::put('ordenes/{orden}/egreso', 'AtencionController@saveEgreso');

    Route::post('ordenes/{orden}/datos-orden', 'AtencionController@saveDatosOrden');

    Route::post('ordenes/{orden}/copy-dx', 'AtencionController@copyDxIngreso');

    Route::put('ordenes/{orden}/anular', 'AtencionController@anularOrden');

    Route::get('buscar/solicitud', 'AtencionController@buscarSolicitud');

    Route::apiResource('atencion-diagnosticos', 'AtencionDiagnosticoController')
        ->parameters(['atencion-diagnosticos' => 'atencionDiagnostico']);
    
    Route::apiResource('atencion-procedimientos', 'AtencionProcedimientoController')
        ->parameters(['atencion-procedimientos' => 'atencionProcedimiento']);
    
    Route::put('atencion-diagnosticos/{atencionDiagnostico}/sub-clasificacion', 'AtencionDiagnosticoController@updateSubClasificacion');
    
});
