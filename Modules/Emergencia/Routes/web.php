<?php

Route::prefix('emergencia')->group(function() {

    Route::get('/common', 'CommonController@index');

    Route::get('/test', 'TestController@index');


    Route::apiResource('/ingresos', 'IngresoController');
    Route::get('/ingresos/{ingreso}/ticket', 'IngresoController@ticket');

    Route::apiResource('/signos-vitales', 'SignosVitalesController')->parameters([
        'signos-vitales' => 'signosVitales'
    ]);

    // TRIAJES
    Route::apiResource('/triajes', 'TriajeController');
    // Route::get('/triajes/historial', 'TriajeController@historial');
    Route::get('/triajes/{triaje}/admision', 'TriajeController@admision');
    Route::get('/triajes/{triaje}/ficha', 'TriajeController@ficha');
    // Route::get('/triajes/foto/{IdTriaje}', 'TriajeController@foto');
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


    // Route::apiResource('/atenciones', 'AtencionController')->parameters([
    //     'atenciones' => 'atencion'
    // ]);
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

    // CONSUTA EMERGENCIA
    Route::get('/atenciones/{atencion}/consulta-emergencia', 'AtencionController@getConsultaEmergencia');
    Route::put('/atenciones/{atencion}/consulta-emergencia', 'AtencionController@saveConsultaEmergencia');

    // GET_TRIAJE
    Route::get('/atenciones/{atencion}/triaje', 'AtencionController@getTriaje');

    Route::post('/atenciones/validate-agregar-transf', 'AtencionController@validateAddTransf');
    Route::post('/admision/validar-infeccion-intrahos', 'AtencionControllerOId@validarInfeccionIntrahos');

    Route::get('/transferencias', 'TransferenciaController@index');
    Route::post('/transferencias', 'TransferenciaController@store');
    Route::delete('/transferencias/{IdEstancia}', 'TransferenciaController@destroy');

    Route::post('/transferencias/{IdEstancia}/recibir', 'TransferenciaController@recibir');

    //OK
    Route::apiResource('/pacientes', 'PacienteController');
    Route::get('/pacientes/buscar/reniec-local', 'PacienteController@buscarReniecLocal');
    Route::get('/pacientes/{paciente}/show-in-atencion', 'PacienteController@showInAtencion');
    Route::get('/pacientes/{paciente}/info', 'PacienteController@info');

    Route::get('/pacientes/{paciente}/antecedentes', 'PacienteController@getAntecedentes');
    Route::post('/pacientes/{paciente}/antecedentes', 'PacienteController@updateAntecedentes');
    Route::get('/pacientes/{paciente}/episodios-clinicos', 'PacienteController@getEpisodiosClinicos');

    // RECETAS
    Route::apiResource('/receta-servs', 'RecetaServController');
    Route::get('/receta-servs/{recetaServ}/ticket', 'RecetaServController@ticket');

    Route::apiResource('/receta-farms', 'RecetaFarmController');
    Route::get('/receta-farms/{recetaFarm}/ticket', 'RecetaFarmController@ticket');
    Route::get('/receta-farms/{recetaFarm}/prescripcion', 'RecetaFarmController@prescripcion');

    // SOLICITUDES
    Route::get('/solicitud-procedimientos', 'SolicitudProcController@index');
    Route::put('/solicitud-procedimientos', 'SolicitudProcController@update');
    Route::get('/solicitud-procedimientos/ticket', 'SolicitudProcController@ticket');

    Route::get('/recetas/header/meta', 'RecetaController@getHeaderMeta');

    // DIAGNOSTICOS
    Route::apiResource('/atencion-diagnosticos', 'AtencionDiagnosticoController')->parameters([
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

    Route::get('/evoluciones/historial/prescripciones', 'EvolucionController@historialPrescripciones');

    Route::post('/evolucion-prescripciones', 'EvolucionPrescripcionController@storeMany');

    Route::apiResource('/evolucion-dietas', 'EvolucionDietaController')->parameters([
        'evolucion-dietas' => 'evolucionDieta'
    ]);;

    Route::apiResource('/evolucion-diagnosticos', 'EvolucionDiagnosticoController')->parameters([
        'evolucion-diagnosticos' => 'evolucionDiagnostico'
    ]);;


    Route::get('/visitas-medicas/{visitaMedica}/recetas-previas', 'VisitaMedicaController@recetasPrevias');
    Route::get('/visitas-medicas/{visitaMedica}/recetas-previas/{receta}', 'VisitaMedicaController@recetaPreviaDetalle');

    Route::post('/visitas-medicas/{visitaMedica}/inidicaciones/generar', 'VisitaMedicaController@generateIndicaciones');
    Route::put('/visitas-medicas/{visitaMedica}/inidicaciones', 'VisitaMedicaController@updateIdicaciones');



    // 2023
    // INTERCONSULTAS
    Route::apiResource('/interconsultas', 'InterconsultaController');
    Route::put('/interconsultas/{interconsulta}/respuesta', 'InterconsultaController@saveRespuesta');


    Route::get('reporte/atencion-ingresos', 'ReporteController@atencionIngresos');
    Route::get('reporte/altas-atencion', 'ReporteController@altasAtencion');
    Route::get('reporte/ocupacion-camas', 'ReporteController@ocupacionCamas');
    Route::get('reporte/ingresos', 'ReporteController@ingresos');


    // ALERGIAS
    Route::apiResource('alergias', 'AlergiaController');
    Route::put('tiene-alergias', 'AlergiaController@updateTieneAlergias');
});
