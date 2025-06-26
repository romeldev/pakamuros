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
use Modules\CentroQuirurgico\Http\Controllers\AtencionController;
use Modules\CentroQuirurgico\Http\Controllers\ProgramacionController;
use Modules\CentroQuirurgico\Http\Controllers\RespuestaChecklistController;
use Modules\CentroQuirurgico\Http\Controllers\ReporteAnestesiologoController;
use Modules\CentroQuirurgico\Http\Controllers\ReporteChequeoPreSopController;
use Modules\CentroQuirurgico\Http\Controllers\InstrumentoEnfermeriaController;

Route::prefix('cqx')->group(function () {
    Route::get('common', 'CommonController@index');

    Route::prefix('sop')->group(function () {

        Route::prefix('solicitud')->group(function () {
            Route::post('complicacion', 'SOPSolicitudController@complicacionStore');
            Route::post('consecuencia-notratam', 'SOPSolicitudController@consecuenciaNotratamStore');
            Route::get('index', 'SOPSolicitudController@index');
            Route::get('print/{solicitud}', 'SOPSolicitudController@print');
            Route::put('solicitudes/{id}/estado', 'SOPSolicitudController@updateStatus');
            Route::post('motivo/{id}/agregar-motivo', 'SOPSolicitudController@agregarMotivo');
            Route::get('tiposolicitud',  'SOPSolicitudController@tipo');

          //  Route::post('actualizar_motivo/{id}', 'SOPSolicitudController@updatemotivo');
        //  Route::post('/atenciones/{atencion}/agregar-motivo', 'SOPSolicitudController@agregarMotivo');


        });
        Route::resource('solicitud', SOPSolicitudController::class);

        Route::resource('programacion-cab', SOPProgramacionCabController::class);
        Route::resource('programacion', SOPProgramacionController::class);
    });

    // Route::get('solicitudes-sop/{solicitudSop}', [SolicitudSopController::class, 'show']);
    // Route::get('solicitudes-sop/{solicitudSop}', 'SolicitudSopController@show');

    Route::apiResource('reportes-anestesiologicos', 'ReporteAnestesiologoController')->parameters([
        'reportes-anestesiologicos' => 'reporteAnestesiologo'
    ]);

    Route::get('reportes-anestesiologicos/calc/report', [ReporteAnestesiologoController::class, 'calcReport']);
    Route::get('reportes-anestesiologicos/{reporteAnestesiologo}/reporte', [ReporteAnestesiologoController::class, 'report']);


    Route::get('/programaciones/buscar/cuentas', [ProgramacionController::class, 'buscarCuentas']);
    Route::get('/programaciones/buscar/solicitudes-sop', [ProgramacionController::class, 'buscarSolicitudesSop']);
    Route::get('/programaciones/generar/reporte', [ProgramacionController::class, 'generarReporte']);
    Route::get('/programaciones/buscar/hospitalizaciones/{idAtencion}', [ProgramacionController::class, 'buscarCuentaHospitalizacion']);
    Route::get('/programaciones/buscar/cuentasCE/{idAtencion}', [ProgramacionController::class, 'buscarCuentaCE']);


    // Route::post('detener-duplicacion/{id}', 'SignoVitalController@detenerDuplicacion');
    // Route::post('iniciar-duplicacion/{id}', 'SignoVitalController@iniciarDuplicacion');
    // Route::post('ejecutar-duplicacion/{id}', 'SignoVitalController@ejecutarDuplicacion');
    Route::post('iniciar-duplicacion', 'SignoVitalController@iniciarDuplicacion');
    Route::post('ejecutar-duplicacion', 'SignoVitalController@duplicarUltimoRegistro');
    Route::post('detener-duplicacion', 'SignoVitalController@finalizarDuplicacion');


     //reporte pdf
    // Route::get('escaladetalle/escalaDownton', 'ReporteAnestesiologoController@escalaDownton');


    Route::apiResource('notas-quirurgico', 'NotaQuirurgicoController')->parameters([
        'notas-quirurgico' => 'NotaQuirurgico'
    ]);
    Route::post('actualizar_notas_null/{id}', 'NotaQuirurgicoController@updatenotasnull');
    Route::post('actualizar_notasdatossubjetivos_null/{id}', 'NotaQuirurgicoController@updatenotadatossubjetivossnull');
    Route::post('actualizar_apreciacion_null/{id}', 'NotaQuirurgicoController@updateapreciacionnull');
    Route::post('actualizar_plan_null/{id}', 'NotaQuirurgicoController@updateplannnull');
    Route::get('eliminar-nota/{id}', 'NotaQuirurgicoController@eliminarnota');
    Route::get('obtenerultimafecha_apertura/{idAtencion}', 'NotaQuirurgicoController@obtenerultimafecha_apertura');


    Route::apiResource('signos-vitales', 'SignoVitalController')->parameters([
        'signos-vitales' => 'signoVital'
    ]);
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

    Route::get('datos-signos', 'ReporteAnestesiologoController@obtenerSignosVitales');
    Route::get('get_id_reporte_anestesiologo/{idAtencion}','NotaQuirurgicoController@getIdReporteAnestesiologo');


    Route::get('grafica-sv', 'ReporteAnestesiologoController@graficaSv');
    Route::get('grafica/{idAtencion}', 'SignoVitalController@obtenerHistorialAgrupado');


    Route::apiResource('programaciones', 'ProgramacionController')->parameters([
        'programaciones' => 'programacion'
    ]);
    Route::apiResource('checklist', 'ChecklistController')->parameters([
        'checklist' => 'checklist'
    ]);
    Route::apiResource('respuesta', 'RespuestaChecklistController')->parameters([
        'respuesta' => 'respuesta'
    ]);
     Route::get('/respuesta/{reporteRespuesta}/reporte', [RespuestaChecklistController::class, 'reporte']);


    Route::apiResource('reporte-cirujano', 'ReporteCirujanoController')->parameters([
        'reporte-crirujano' => 'reporteCirujano'
    ]);

    Route::post('reporte-cirujano', 'ReporteCirujanoController@store');
    Route::put('reporte-cirujano/{reporteCirujano}', 'ReporteCirujanoController@update');
    Route::get('reporte-cirujano/{reporteCirujano}/report', 'ReporteCirujanoController@report');
    Route::get('reporte-cirujano/{reporteCirujano}/generate', 'ReporteCirujanoController@generate');
    Route::get('reporte-cirujano/{reporteCirujano}/documento', 'ReporteCirujanoController@documento');
    Route::get('ultima-fecha', 'ReporteCirujanoController@ultimafecha');
    Route::post('guardar-profesionalescirujanos', 'ReporteCirujanoController@profesionales');
    Route::post('guardar-datoscirujano', 'ReporteCirujanoController@datosCirujano');
    Route::post('guardar-fechas-cirujano', 'ReporteCirujanoController@guardarfechas');
    Route::get('historial-reporte/{atencion}/historial', 'ReporteCirujanoController@historial');
    Route::post('eliminar-cirujano', 'ReporteCirujanoController@eliminarcirujano');




    


    Route::apiResource('reporte-anestesiologo', 'ReporteAnestesiologoController')->parameters([
        'reporte-anestesiologo' => 'reporteAnestesiologo'
    ]);
    

    Route::post('reporte-anestesiologo', 'ReporteAnestesiologoController@store');
    Route::post('guardar-fechas', 'ReporteAnestesiologoController@guardarfechas');
    Route::post('guardar-profesionales', 'ReporteAnestesiologoController@profesionales');
    Route::post('guardar-datos', 'ReporteAnestesiologoController@datos');
    Route::post('eliminar-profesional', 'ReporteAnestesiologoController@eliminarProfesional');
    Route::get('ultima-fecha-anestesiologo', 'ReporteAnestesiologoController@ultimafecha');
    Route::post('eliminar-anestesiologo', 'ReporteAnestesiologoController@eliminaranestesiologo');



    Route::put('reporte-anestesiologo/{reporteAnestesiologo}', 'ReporteAnestesiologoController@update');
    Route::get('reporte-anestesiologo/{reporteAnestesiologo}/report', 'ReporteAnestesiologoController@report');
    Route::get('reporte-cirujano/{reporteCirujano}/report', 'ReporteCirujanoController@report');


    //Route::get('/atenciones/{atencion}', [AtencionController::class, 'show']);
    Route::get('/atenciones/{atencion}', [AtencionController::class, 'show']);


    Route::apiResource('/reportes-chequeos-pre-sop', 'ReporteChequeoPreSopController')->parameters([
        'reportes-chequeos-pre-sop' => 'reporteChequeoPreSop'
    ]);
    Route::post('/guardarLVCS', 'ReporteChequeoPreSopController@guardarLVCS');//se agrego
    Route::post('/guardar-detalle', 'ReporteChequeoPreSopController@guardarDetalleLVCS');//se agrego

    Route::get('reporte-lvcs/{idReporte}/detalle/{tipoDetalle}', [ReporteChequeoPreSopController::class, 'getDetalleLVCS']);


    Route::get('/reportes-chequeos-pre-sop/{reporteChequeoPreSop}/reporte', [ReporteChequeoPreSopController::class, 'reporte']);
   // Route::get('/reportes-chequeos-pre-sop/{reporteChequeoPreSop}/{Tipo}/reporte', [ReporteChequeoPreSopController::class, 'reporte']);
    Route::get('/search/insumos', 'ReporteChequeoPreSopController@insumos');
    Route::get('/search/equipos', 'ReporteChequeoPreSopController@equipos');//se agrego
    Route::get('/search/instrumentos', 'ReporteChequeoPreSopController@instrumentos');//se agrego
    Route::get('/search/recetas', 'ReporteChequeoPreSopController@recetas');//se agrego
    Route::get('/search/enfermeros', 'ReporteChequeoPreSopController@enfermeros');//se agrego
  // Route::get('reportes-chequeos-sop/{reporteChequeoPreSop}/report', 'ReporteChequeoPreSopController@report');


    Route::apiResource('/receta-quirurgico', 'RecetaQuirurgicoController');



    Route::apiResource('instrumento-enfermeria', 'InstrumentoEnfermeriaController')->parameters([
        'instrumento-enfermeria' => 'instrumentoEnfermeria'
    ]);
    Route::get('/instrumento-enfermeria/{reporteInstrumentoEnfermeria}/reporte', [InstrumentoEnfermeriaController::class, 'reporte']);

    Route::prefix('rq')->group(function () {
        Route::apiResource('cardiologico', 'RQCardioController')->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['cardiologico' => 'seguimiento']);
        Route::get('cardiologico/{seguimiento}/{format}', 'RQCardioController@export');

        Route::apiResource('anestesiologico', 'RQAnestesioController')->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['anestesiologico' => 'seguimiento']);
        Route::get('anestesiologico/{seguimiento}/{format}', 'RQAnestesioController@export');

        Route::apiResource('otro', 'RQOtroController')->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['otro' => 'seguimiento']);
        Route::get('otro/{seguimiento}/{format}', 'RQOtroController@export');

        Route::apiResource('carga-lab', 'RQCargaLabController')->only(['index', 'show', 'store', 'destroy'])->parameters(['carga-lab' => 'cargaLab']);
    });
});
