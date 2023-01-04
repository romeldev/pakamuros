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

use App\Classes\RENIEC;

Route::prefix('emergencia')->group(function() {

    Route::get('/common', 'CommonController@index');

    Route::get('/test', 'TestController@index');


    Route::apiResource('/pre/admisiones', 'PreAdmisionController')->only(['index', 'store', 'update', 'show', 'destroy']);

    Route::apiResource('/signos-vitales', 'SignosVitalesController')->only(['update', 'show']);

    Route::get('/admision/atenciones', 'AtencionControllerOId@atenciones');
    Route::get('/admision/atenciones/{IdAtencion}', 'AtencionControllerOId@show');
    Route::get('/admision/meta', 'AtencionControllerOId@metaData');
    Route::get('/admision/buscar-paciente', 'AtencionControllerOId@buscarPaciente');



    Route::apiResource('/admisiones', 'AdmisionController')->parameters([
        'admisiones' => 'atencion'
    ]);
    Route::get('/admisiones/{atencion}/bill', 'AdmisionController@bill');
    Route::get('/admisiones/{atencion}/historia', 'AdmisionController@historia');
    Route::get('/admisiones/consulta/triaje-ingreso', 'AdmisionController@consultaTriaje');
    Route::post('/admisiones/{atencion}/cerrar-cuenta', 'AdmisionController@cerrarCuenta');
    Route::get('/admisiones/verificar/hospitalizado', 'AdmisionController@verificarHospitalizado');


    // Route::apiResource('/atenciones', 'AtencionController')->parameters([
    //     'atenciones' => 'atencion'
    // ]);
    Route::get('/atenciones/{atencion}/info', 'AtencionController@info');
    Route::get('/atenciones/{atencion}/info-estancias', 'AtencionController@infoEstancias');
    Route::get('/atenciones/{atencion}/show-in-consulta', 'AtencionController@showInConsulta');
    Route::get('/atenciones/{atencion}/show-in-alta', 'AtencionController@showInAlta');

    //ALTA
    Route::put('/atenciones/{atencion}/alta', 'AtencionController@saveAlta');
    Route::delete('/atenciones/{atencion}/alta', 'AtencionController@deleteAlta');

    // ANAMNESIS
    Route::get('/atenciones/{IdAtencion}/anamnesis', 'AtencionController@getAnamnesis');
    Route::post('/atenciones/{IdAtencion}/anamnesis', 'AtencionController@saveAnamnesis');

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

    // RECETA
    Route::apiResource('/recetas', 'RecetaController');
    Route::get('/recetas/{receta}/ticket', 'RecetaController@ticket');
    Route::get('/recetas/{receta}/receta-indicacion', 'RecetaController@recetaIndicacion');

    // SOLICITUDES
    Route::get('/solicitud-procedimientos', 'SolicitudProcController@index');
    Route::put('/solicitud-procedimientos', 'SolicitudProcController@update');
    Route::get('/solicitud-procedimientos/ticket', 'SolicitudProcController@ticket');

    Route::get('/recetas/header/meta', 'RecetaController@getHeaderMeta');

    // DIAGNOSTICOS
    Route::apiResource('/atencion-diagnosticos', 'AtencionDiagnosticoController')->parameters([
    ]);

    // ESTANCIAS
    Route::apiResource('/estancias', 'EstanciaController')->parameters([
        'estancias' => 'estancia'
    ])->only(['index', 'store', 'show', 'destroy']);
    Route::put('/estancias/{estancia}/receive', 'EstanciaController@receive');

    // TRIAJES
    Route::get('/triajes/historial', 'TriajeController@historial');
    Route::apiResource('/triajes', 'TriajeController')->only(['update', 'show']);
    Route::get('/triajes/{triaje}/ticket', 'TriajeController@ticket');
    Route::get('/triajes/{triaje}/ficha', 'TriajeController@ficha');
    Route::get('/triajes/foto/{IdTriaje}', 'TriajeController@foto');
    Route::get('/triajes/valores/normales', 'TriajeController@valoresNormales');

    Route::get('/triajes/reporte/general', 'TriajeController@reporteGeneral');


    // VISITAS ENFERMERIA
    Route::apiResource('/atenciones/{IdCuenta}/visitas-enfermeria', 'VisitaEnfermeriaController');
    Route::get('/atenciones/{IdCuenta}/visitas-enfermeria/admin/medicamentos', 'VisitaEnfermeriaController@adminMedicamentos');
    Route::get('/atenciones/{IdCuenta}/visitas-enfermeria/data/sv', 'VisitaEnfermeriaController@getDataSV');


    Route::apiResource('/visitas-medicas', 'VisitaMedicaController')
    ->parameters([
        // 'visitas_medica' => 'visita_medica'
        'visitas_medica' => 'visita'
    ]);

    Route::apiResource('/visita-diagnosticos', 'VisitaDiagnosticoController')->parameters([
        'visita-diagnosticos' => 'visitaDiagnostico'
    ]);;


    Route::get('/visitas-medicas/{visitaMedica}/recetas-previas', 'VisitaMedicaController@recetasPrevias');
    Route::get('/visitas-medicas/{visitaMedica}/recetas-previas/{receta}', 'VisitaMedicaController@recetaPreviaDetalle');

    Route::post('/visitas-medicas/{visitaMedica}/inidicaciones/generar', 'VisitaMedicaController@generateIndicaciones');
    Route::put('/visitas-medicas/{visitaMedica}/inidicaciones', 'VisitaMedicaController@updateIdicaciones');



    // 2023
    // INTERCONSULTAS
    Route::apiResource('/interconsultas', 'InterconsultaController');
    Route::post('/interconsultas/{interconsulta}/respuesta', 'InterconsultaController@saveRespuesta');
    Route::post('/interconsultas/{interconsulta}/consulta', 'InterconsultaController@saveConsulta');


});
