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

Route::prefix('obstetricia')->group(function() {
    
    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);
    Route::apiResource('signos-vitales', 'SignoVitalController')->parameters([
        'signos-vitales' => 'signoVital'
    ]);
    Route::apiResource('egresos24', 'Egreso24Controller')->parameters([
        'egresos24' => 'egreso24'
    ]);
    Route::get('grafica-sv', 'ObstetriciaController@graficaSv');
    Route::apiResource('notas-obstetricia', 'NotaObstetriciaController')->parameters([
        'notas-obstetricia' => 'NotaObstetricia'
    ]);

    Route::get('nota/pdf/{id}', 'NotaReporteController@pdf');
    Route::get('notaVista/pdfVistaPrevia/{id}', 'NotaReporteController@pdfVistaPrevia');

    Route::post('notas-obstetricia/cerrar-nota/', 'NotaObstetriciaController@cerrarestadonota');
    Route::get('fechaapertura/{idAtencion}', 'NotaObstetriciaController@obtenerNotaObstetrcia');
    Route::get('obtenerultimafecha_apertura/{idAtencion}', 'NotaObstetriciaController@obtenerultimafecha_apertura');

    Route::get('notas-obstetricia/eliminar-nota/{id}', 'NotaObstetriciaController@eliminarnota');
    Route::get('notas-obstetricia/getMetaEnfermeroForm/', 'NotaObstetriciaController@getMetaEnfermeroForm');
    Route::get('get_nombre_paciente/{id}', 'NotaObstetriciaController@get_nombre_paciente');
    Route::get('get_nombre_servicio/{id}', 'NotaObstetriciaController@get_nombre_servicio');
    Route::get('get_nombre_usuario', 'NotaObstetriciaController@get_nombre_usuario');
    Route::post('actualizar_notas_null/{id}', 'NotaObstetriciaController@updatenotasnull');
    Route::post('actualizar_notasdatossubjetivos_null/{id}', 'NotaObstetriciaController@updatenotadatossubjetivossnull');
    Route::post('saveupdateEnfNotasDiagnosticos', 'NotaObstetriciaController@saveupdateEnfNotasDiagnosticos');
    Route::post('saveupdateEnfNotasPlan', 'NotaObstetriciaController@saveupdateEnfNotasPlan');
    Route::post('saveupdateEnfNotasIntervencion', 'NotaObstetriciaController@saveupdateEnfNotasIntervencion');

    Route::get('obtenerfechaintervencion/{idAtencion}', 'NotaObstetriciaController@obtenerfechainter');
    Route::get('obtenerfechaevaluacion/{idAtencion}', 'NotaObstetriciaController@obtenerfechaEvol');

    Route::post('saveupdateEnfNotasEvaluacion', 'NotaObstetriciaController@saveupdateEnfNotasEvaluacion');
    Route::post('saveupdateEnfNotasEvaluaciones', 'NotaObstetriciaController@saveupdateEnfNotasEvaluaciones');
    Route::post('saveupdateEnfNotasPlanes', 'NotaObstetriciaController@saveupdateEnfNotasPlanes');
    Route::post('saveupdateEnfNotasDiagnosti', 'NotaObstetriciaController@saveupdateEnfNotasDiagnosti');
    Route::post('destroyAnalisis', 'NotaObstetriciaController@destroyAnalisis');
    Route::post('destroyPlan', 'NotaObstetriciaController@destroyPlan');
    Route::post('destroyIntervencion', 'NotaObstetriciaController@destroyIntervencion');
    Route::post('destroyEvalucion', 'NotaObstetriciaController@destroyEvalucion');

    // Balance Hidrico
    Route::apiResource('bHidrico', 'BalanceHidricoController')->parameters([
        'bHidrico' => 'bHidrico'
    ]);
    Route::get('bHidrico/{bHidrico}/hoja-balance', 'BalanceHidricoController@hojaBalance');
    Route::post('bHidrico/{bHidrico}/cerrar', 'BalanceHidricoController@cerrarBalance');
    Route::post('bHidrico/{bHidrico}/abrir', 'BalanceHidricoController@abrirBalance');

    // Balance Hidrico Detalle
    Route::apiResource('bHDetalle', 'BalanceHidricoDetalleController')->parameters([
        'bHDetalle' => 'bHDetalle'
    ]);
    Route::get('parametroBh/historial-turno', 'BalanceHidricoDetalleController@historial');
    Route::get('parametroBh/delete', 'BalanceHidricoDetalleController@detalleParametroDelete');
    Route::get('parametroBh/save', 'BalanceHidricoDetalleController@detalleParametroSave');



});
