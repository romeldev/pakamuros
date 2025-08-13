<?php

Route::prefix('emergencia')->middleware('multi_auth:web,sanctum,api')->group(function() {
    Route::get('/triajes/{triaje}/test', 'TriajeController@test');
    Route::get('/triajes/{triaje}/ficha', 'TriajeController@ficha');
});

Route::prefix('emergencia')->middleware('auth')->group(function() {

    Route::get('/common', 'CommonController@index');

    Route::apiResource('/ingresos', 'IngresoController');
    Route::get('/ingresos/{ingreso}/ticket', 'IngresoController@ticket');

    Route::apiResource('/signos-vitales', 'SignosVitalesController')->parameters([
        'signos-vitales' => 'signosVitales'
    ]);

    // TRIAJES
    Route::apiResource('/triajes', 'TriajeController');
    Route::get('/triajes/{triaje}/admision', 'TriajeController@admision');
    Route::get('/triajes/valores/normales', 'TriajeController@valoresNormales');
    Route::get('/triajes/reporte/general', 'TriajeController@reporteGeneral');


    Route::apiResource('/ingresos/{ingreso}/signos-vitales', 'SignosVitalesController')->only(['index', 'store', 'update', 'show', 'destroy']);

    Route::apiResource('/ingresos/{ingreso}/triaje', 'TriajeController')->only(['index', 'store', 'update', 'show', 'destroy']);

    Route::apiResource('/pre/admisiones', 'PreAdmisionController')->only(['index', 'store', 'update', 'show', 'destroy']);


    Route::get('/admision/atenciones', 'AtencionController@atenciones');
    Route::get('/admision/atenciones/{IdAtencion}', 'AtencionController@show');
    Route::get('/admision/meta', 'AtencionController@metaData');
    Route::get('/admision/buscar-paciente', 'AtencionController@buscarPaciente');



    Route::apiResource('/admisiones', 'AdmisionController')->parameters([
        'admisiones' => 'atencion'
    ]);
    Route::get('/admisiones/{atencion}/bill', 'AdmisionController@bill');
    Route::get('/admisiones/{atencion}/historia', 'AdmisionController@historia');
    Route::post('/admisiones/{atencion}/cerrar-cuenta', 'AdmisionController@cerrarCuenta');
    Route::get('/admisiones/verificar/hospitalizado', 'AdmisionController@verificarHospitalizado');
    Route::get('/admisiones/buscar/triaje-ingreso', 'AdmisionController@buscarTriajeIngreso');
    Route::get('/admisiones/buscar/cuenta-origen', 'AdmisionController@buscarCuentaOrigen');
    Route::get('/admisiones/buscar/unico-ingreso', 'AdmisionController@validarUnicoIngreso');


    Route::get('/admisiones/buscar/unico-ingreso', 'AdmisionController@validarUnicoIngreso');

    Route::get('/atenciones', 'AtencionController@index');
    Route::get('/atenciones/{atencion}/info', 'AtencionController@info');
    Route::get('/atenciones/{atencion}/info-estancias', 'AtencionController@infoEstancias');
    Route::get('/atenciones/{atencion}/show-in-consulta', 'AtencionController@showInConsulta');
    Route::get('/atenciones/{atencion}/show-in-alta', 'AtencionController@showInAlta');


    // EVOLUCIONES CON RELACIONES FLAT
    Route::get('/atenciones/{atencion}/evoluciones', 'AtencionController@evoluciones'); //


    //ALTA
    Route::put('/atenciones/{atencion}/alta', 'AtencionController@saveAlta');
    Route::delete('/atenciones/{atencion}/alta', 'AtencionController@deleteAlta');
    Route::get('/atenciones/{atencion}/papeleta', 'AtencionController@papeleta');
    Route::get('/atenciones/{atencion}/epicrisis', 'AtencionController@epicrisis');
    Route::get('/atenciones/{atencion}/historia', 'AtencionController@historia');
    Route::get('/atenciones/{atencion}/informe-alta', 'AtencionController@informeAlta');
    Route::get('/atenciones/{atencion}/informe-medico', 'AtencionController@informeMedico');

    Route::get('/atenciones/{atencion}/historia-emergencia', 'AtencionController@getHistoriaEmergencia');
    Route::delete('/atenciones/{atencion}/historia-emergencia', 'AtencionController@deleteHistoriaEmergencia');
    Route::put('/atenciones/{atencion}/historia-emergencia', 'AtencionController@saveHistoriaEmergencia');

    //HISTORIAL REVERT ALTA
    Route::get('/atenciones/{atencion}/historial-reversion-alta', 'AtencionController@historyReversionAlta');
    

    //PRE-ALTA
    Route::get('/atenciones/{atencion}/prealta', 'AtencionController@getPreAlta');
    Route::put('/atenciones/{atencion}/prealta', 'AtencionController@savePreAlta');

    // CONSUTA EMERGENCIA
    Route::get('/atenciones/{atencion}/consulta-emergencia', 'AtencionController@getConsultaEmergencia');
    Route::put('/atenciones/{atencion}/consulta-emergencia', 'AtencionController@saveConsultaEmergencia');

    // GET_TRIAJE
    Route::get('/atenciones/{atencion}/triaje', 'AtencionController@getTriaje');
    Route::put('/atenciones/{atencion}/triaje', 'AtencionController@updateTriaje');
    Route::post('/atenciones/{atencion}/recibir-paciente', 'AtencionController@recibirPaciente');

    Route::post('/atenciones/validate-agregar-transf', 'AtencionController@validateAddTransf');

    //OK
    Route::apiResource('/pacientes', 'PacienteController');
    Route::get('/pacientes/buscar/reniec-local', 'PacienteController@buscarReniecLocal');
    Route::get('/pacientes/{paciente}/show-in-atencion', 'PacienteController@showInAtencion');
    Route::get('/pacientes/{paciente}/info', 'PacienteController@info');

    Route::get('/pacientes/{paciente}/antecedentes', 'PacienteController@getAntecedentes');
    Route::post('/pacientes/{paciente}/antecedentes', 'PacienteController@updateAntecedentes');
    Route::put('/pacientes/{paciente}/updateMaterna', 'PacienteController@updateMaterna');
    Route::get('/pacientes/{paciente}/episodios-clinicos', 'PacienteController@getEpisodiosClinicos');



    // SOLICITUDES
    Route::get('/solicitud-procedimientos', 'SolicitudProcController@index');
    Route::put('/solicitud-procedimientos', 'SolicitudProcController@update');
    Route::get('/solicitud-procedimientos/ticket', 'SolicitudProcController@ticket');

    // ATENCION-DIAGNOSTICOS
    Route::apiResource('/atencion-diagnosticos', 'AtencionDiagnosticoController')->parameters([
        'atencion-diagnosticos' => 'atencionDiagnostico'
    ]);

    // ESTANCIAS (OK)
    Route::apiResource('/estancias', 'EstanciaController')->parameters([
        'estancias' => 'estancia'
    ])->only(['index', 'store', 'show', 'destroy']);
    Route::put('/estancias/{estancia}/receive', 'EstanciaController@receive');


    // VISITAS ENFERMERIA (DEPRECATED)
    Route::apiResource('/atenciones/{IdCuenta}/visitas-enfermeria', 'VisitaEnfermeriaController');
    Route::get('/atenciones/{IdCuenta}/visitas-enfermeria/admin/medicamentos', 'VisitaEnfermeriaController@adminMedicamentos');
    Route::get('/atenciones/{IdCuenta}/visitas-enfermeria/data/sv', 'VisitaEnfermeriaController@getDataSV');


    Route::apiResource('/evoluciones', 'EvolucionController')->parameters([
        'evoluciones' => 'evolucion',
    ]);

    Route::get('/evoluciones/{evolucion}/reporte', 'EvolucionController@reporte');

    Route::put('/evoluciones/{evolucion}/prescripcion', 'EvolucionController@savePrescripcion');

    Route::get('/evoluciones/{evolucion}/reporteEnfermedad', 'EvolucionController@reporteEnfermedad');

    Route::get('/evoluciones/{evolucion}/reporte-prescripcion', 'EvolucionController@reportePrescripcion');

    // Route::post('/evolucion-prescripciones', 'EvolucionPrescripcionController@storeMany');

    Route::apiResource('/evolucion-dietas', 'EvolucionDietaController')->parameters([
        'evolucion-dietas' => 'evolucionDieta'
    ]);

    Route::apiResource('/evolucion-diagnosticos', 'EvolucionDiagnosticoController')->parameters([
        'evolucion-diagnosticos' => 'evolucionDiagnostico'
    ]);




    // REPORTES
    Route::get('reporte/atencion-ingresos', 'ReporteController@atencionIngresos');
    Route::get('reporte/altas-atencion', 'ReporteController@altasAtencion');
    Route::get('reporte/ocupacion-camas', 'ReporteController@ocupacionCamas');
    Route::get('reporte/ingresos', 'ReporteController@ingresos');

    // REPORTE ATENCIONES INGRESOS
    Route::get('reporte/atencion-diagnostico','ReporteController@emergenciaHospitalizacionIngreso');

    Route::get('reporte/pacientesactuales','ReporteController@pacientesactuales');

    Route::get('reporte/ingreso-diagnostico-no-trasmisible','ReporteController@ingresosDiagnosticoNoTrasmisible');
    Route::get('reportes/{atencion}/{formato}', 'ReporteController@emergenciaHospitalizacionIngresoExport');
    Route::get('excel/', 'ReporteController@excel');
    Route::post('buscar-paciente/', 'ReporteController@buscarPaciente');
    Route::get('reporte/excel/diagnostico-no-trasmisible', 'ReporteController@diagnosticoNoTrasmisibleExcel');
    //Route::get('', 'ReporteController@atencionDiagnosticoExport');
    //Route::get('reportes/{atencion}/{formato}', 'ReporteController@atencionDiagnosticoExport');

    // ALERGIAS
    Route::put('/pacientes/{paciente}/alergias', 'PacienteController@saveAlergias');

    // historia y evoluciones
    Route::get('/atenciones/{atencion}/historiaAll', 'AtencionController@historiaAll');

    Route::apiResource('/egresos', 'EgresoController')
        ->parameters(['egresos' => 'egreso'])
        ->only(['store', 'show', 'destroy']);

    Route::apiResource('/evolucion-indicaciones', 'EvolucionIndicacionController')
        ->parameters(['evolucion-indicaciones' => 'evolucionIndicacion'])
        ->only(['store', 'update', 'destroy']);

    Route::apiResource('/evolucion-funcion-biologica', 'EvolucionFuncionBiologicaController')
            ->parameters(['evolucion-funcion-biologica' => 'evolucionFuncionBiologica']);

});
