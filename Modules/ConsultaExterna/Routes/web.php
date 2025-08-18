<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'ce'], function () {

    Route::get('common', 'CommonController@index');

    // ATENCIONES
    Route::group(['prefix' => 'atencion'], function () {

        // ATENCIONES ODONTOLOGICAS - CONSULTA EXTERNA
        Route::group(['prefix' => 'odonto', 'namespace' => 'Odonto'], function () {
            Route::group(['prefix' => 'tratamiento'], function () {
                Route::get('{evaluacion}/records', 'TratamientoController@records');
                Route::post('{evaluacion}/last', 'TratamientoController@lastCondDental');
                Route::post('{evaluacion}', 'TratamientoController@store');
            });
            Route::post('', 'EvaluacionController@store');
            Route::put('/{evaluacion}', 'EvaluacionController@update');
            Route::post('/{evaluacion}', 'EvaluacionController@crudResource');
            Route::get('filter', 'EvaluacionController@filter');
            Route::get('records', 'EvaluacionController@records');
            Route::get('print/{evaluacion}', 'EvaluacionController@print');
            Route::get('{type}', 'EvaluacionController@download');
        });


        Route::group(['prefix' => 'ordenes-medicas'], function () {
            Route::get('filter', 'OrdenesMedicasController@filter');
            Route::get('records', 'OrdenesMedicasController@records');
            Route::get('{type}', 'OrdenesMedicasController@download');
        });
    });

    Route::apiResource('triajes', 'TriajeController');
    Route::get('triajes/buscar/atencion-cuenta', 'TriajeController@buscarAtencionCuenta');
    Route::get('triajes/buscar/atencion-paciente/{paciente}', 'TriajeController@buscarAtencionPaciente');
});


Route::group(['prefix' => 'externa'], function () {

    Route::get('common', 'CommonController@index');

    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    //ANTECEDENTES 
     Route::post('detalles-patologicos', 'AntecedenteController@registrarDetallePatologico');
     Route::post('detalles-familiares', 'AntecedenteController@registrarDetalleFamiliar');
     Route::post('detalles-quirurgicos', 'AntecedenteController@registrarDetalleQuirurgico');
     Route::post('detalles-alergia', 'AntecedenteController@registrarDetalleAlergia');
     Route::post('detalles-ginecologica', 'AntecedenteController@registrarDetalleGinecologico');
     Route::post('detalles-obstetrico', 'AntecedenteController@registrarDetalleObstetrico');
      Route::get('fuente-financiamiento', 'AntecedenteController@servicios');
    
    
    
    Route::get('report-citas', 'ReporteCitasController@records');
    Route::get('records', 'ReporteCitasController@records');
    // Route::get('report-citas', 'ReporteCitasController@reporteCitas');
    Route::get('{type}/download', 'ReporteCitasController@donwload');
    // Route::get('{type}', 'ReporteCitasController@donwload');
    // Route::get('report-citas/{type}', 'ReporteCitasController@donwload');
    Route::post('buscar-servicio', 'ReporteCitasController@buscarServicios');
    Route::get('reporte-citas/pdf', 'ReporteCitasController@searchReport');

    Route::put('atenciones/{atencion}/consulta', 'AtencionController@saveConsulta');
    Route::put('atenciones/{atencion}/odonto/evaluacion', 'AtencionController@saveEvaluacionOdonto');
    Route::get('atenciones/{atencion}/consulta', 'AtencionController@getConsulta');
    Route::get('atenciones/{atencion}/hoja-atencion', 'AtencionController@hojaAtencion');
    Route::get('reportes/{atencion}/{formato}', 'ReportesController@index');
    Route::get('reportes/{cuenta}/historia/pc', 'ReportesController@historiaPc');
    Route::get('atenciones/{atencion}/historial', 'AtencionController@historial');

    Route::get('atencioness/{atencion}/historiall', 'AtencionController@historialExamen');

    Route::get('atenciones/reporte/his', 'AtencionController@reporteHis');
    Route::get('atenciones/{atencion}/ticket', 'AtencionController@ticket');
    Route::get('atenciones/{atencion}/historia', 'AtencionController@historia');

    Route::put('atenciones/{atencion}/egreso', 'AtencionController@saveEgreso');
    Route::delete('atenciones/{atencion}/egreso', 'AtencionController@deleteEgreso');

    Route::put('atenciones/{atencion}/consulta', 'AtencionController@saveConsulta');

    Route::apiResource('atencion-diagnosticos', 'AtencionDiagnosticoController')->only(['store', 'update', 'destroy'])
        ->parameters(['atencion-diagnosticos' => 'atencionDiagnostico']);

    Route::put('atencion-diagnosticos/{atencionDiagnostico}/sub-clasificacion', 'AtencionDiagnosticoController@updateSubClasificacion');

    Route::apiResource('atencion-procedimientos', 'AtencionProcedimientoController')->only(['store', 'update', 'destroy'])
        ->parameters(['atencion-procedimientos' => 'atencionProcedimiento']);

    Route::put('atenciones/{atencion}/sincronizaLab', 'AtencionController@updateSincronizaLab') ;

    Route::apiResource('citas', 'CitaController')->only(['store', 'show', 'update', 'destroy'])
        ->parameters(['citas' => 'cita']);

    Route::get('citas/buscar/citas', 'CitaController@buscar');
    // Route::get('citas/programacion/refresh', 'CitaController@refreshProgramacion');

    Route::apiResource('atenciones-maternas', 'AtencionMaternaController')->only(['show', 'store', 'update', 'destroy'])
        ->parameters(['atenciones-maternas' => 'atencionMaterna']);


    Route::apiResource('programaciones-medicas', 'ProgramacionMedicaController')->only(['show'])
        ->parameters(['programaciones-medicas' => 'programacionMedica']);

    Route::apiResource('admisiones', 'AdmisionController')->only(['store', 'update', 'show', 'destroy'])
        ->parameters(['admisiones' => 'admision']);

    Route::get('admisiones/paciente/{paciente}/historial', 'AdmisionController@pacienteHistorial');
    Route::post('admisiones/evento/message', 'AdmisionController@eventoCita');
    Route::get('cupos-ocupados', 'CitaController@buscarCuposOcupados');
    Route::get('cupos-ocupados-list', 'CitaController@listarCuposOcupados');
    Route::get('cupo-ocupado-delete', 'CitaController@cupoOcupadoDelete');

    // transferencia cita
    Route::get('citas-periodo-servicio','CitaController@listarCitaPeriodoServicio');
    Route::post('transferir-cita','CitaController@transferirCita');

    //fua71
    Route::get('receta-vinculada','AdmisionController@listarRecetaVinculada');

});
