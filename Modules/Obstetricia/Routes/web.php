<?php

use Modules\Obstetricia\Http\Controllers\AtencionController;
use Modules\Obstetricia\Http\Controllers\NotaEnfermeriaController;

Route::prefix('obstetricia')->group(function() {

    Route::get('common', 'CommonController@index');

    Route::get('camas', 'GestionCamaController@index');
    Route::get('camas/transferencias-pendientes', 'GestionCamaController@transferenciasPedientes');
    Route::post('camas/recibir-transferencia', 'GestionCamaController@recibirTransferencia');
    Route::get('atenciones/{atencion}/historial', 'AtencionController@historial');
   // Route::get('print/{solicitud}', 'AtencionController@print');
  //  Route::get('reportes-anestesiologicos/{reporteAnestesiologo}/reporte', [AtencionController::class, 'report']);
    Route::get('atenciones/{reporteConsentimiento}/report', 'AtencionController@report');
    Route::get('atenciones/{reporteConsentimientoDocencia}/reportDocencia', 'AtencionController@reportDocencia');
    Route::get('atenciones/{reporteConsentimientoParto}/reportParto', 'AtencionController@reportParto');
    Route::get('atenciones/{reporteConsentimientoImplantes}/reportImplantes', 'AtencionController@reportImplantes');
    Route::get('atenciones/{reportePartoEutocico}/reportPartoEutocico', 'AtencionController@reportPartoEutocico');
    Route::get('atenciones/{reportePruebaElisa}/reportPruebaElisa', 'AtencionController@reportPruebaElisa');


    Route::apiResource('atenciones', 'AtencionController')->only(['index', 'show'])->parameters(['atenciones' => 'atencion']);

    Route::apiResource('signos-vitales', 'SignoVitalController')->parameters([
        'signos-vitales' => 'signoVital'
    ]);


    Route::apiResource('notas-enfermeria', 'NotaEnfermeriaController')->parameters([
        'notas-enfermeria' => 'notaEnfermeria'
    ]);
    // Route::apiResource('notas-obstetricia', 'NotaEnfermeriaController')->parameters([
    //     'notas-obstetricia' => 'notaobstetricia'
    // ]);

    Route::get('/index', 'CamasController@index');
    Route::get('/show/{id}', 'CamasController@show');
    Route::post('/store', 'CamasController@store');
    Route::post('/update/{id}', 'CamasController@update');
    Route::post('/destroy/{id}', 'CamasController@destroy');
    Route::get('/modal_data', 'CamasController@modal_data');
    Route::get('/list/{IdServicioPropietario}', 'CamasController@listado');


    Route::get('nota/pdf/{id}', 'NotaReporteController@pdf');
    Route::get('notaVista/pdfVistaPrevia/{id}', 'NotaReporteController@pdfVistaPrevia');

    // Route::get('notas-enfermeria/cerrar-nota/{id}/{fecha}/{hora}/{idmedico}', 'NotaEnfermeriaController@cerrarestadonota');
    Route::post('notas-enfermeria/cerrar-nota/', 'NotaEnfermeriaController@cerrarestadonota');
    Route::post('saveanamnesis', 'NotaEnfermeriaController@saveAnamnesis');
    Route::post('saveobjetivos', 'NotaEnfermeriaController@saveObjetivos');
    Route::get('fechaapertura/{idAtencion}', 'NotaEnfermeriaController@obtenerNotaEnfermeria');
    // Route::get('obtenerultimafecha_apertura', 'NotaEnfermeriaController@obtenerultimafecha_apertura');
    Route::get('obtenerultimafecha_apertura/{idAtencion}', 'NotaEnfermeriaController@obtenerultimafecha_apertura');
    Route::get('notas-enfermeria/{reporteEnfermeria}/report', 'NotaEnfermeriaController@report');
    Route::get('notas-enfermeria/{reportePrevia}/reportprevia', 'NotaEnfermeriaController@reportprevia');




    Route::get('notas-enfermeria/eliminar-nota/{id}', 'NotaEnfermeriaController@eliminarnota');
    Route::get('notas-enfermeria/getMetaEnfermeroForm/', 'NotaEnfermeriaController@getMetaEnfermeroForm');
    Route::get('get_nombre_paciente/{id}', 'NotaEnfermeriaController@get_nombre_paciente');
    Route::get('get_nombre_servicio/{id}', 'NotaEnfermeriaController@get_nombre_servicio');
    Route::get('get_nombre_usuario', 'NotaEnfermeriaController@get_nombre_usuario');
    Route::post('actualizar_notas_null/{id}', 'NotaEnfermeriaController@updatenotasnull');
    Route::post('actualizar_notasdatossubjetivos_null/{id}', 'NotaEnfermeriaController@updatenotadatossubjetivossnull');
    Route::post('saveupdateEnfNotasDiagnosticos', 'NotaEnfermeriaController@saveupdateEnfNotasDiagnosticos');
    Route::post('saveupdateEnfNotasPlan', 'NotaEnfermeriaController@saveupdateEnfNotasPlan');
    Route::post('saveupdateEnfNotasIntervencion', 'NotaEnfermeriaController@saveupdateEnfNotasIntervencion');

    Route::get('obtenerfechaintervencion/{idAtencion}', 'NotaEnfermeriaController@obtenerfechainter');
    Route::get('obtenerfechaevaluacion/{idAtencion}', 'NotaEnfermeriaController@obtenerfechaEvol');

    Route::post('saveupdateEnfNotasEvaluacion', 'NotaEnfermeriaController@saveupdateEnfNotasEvaluacion');
    Route::post('saveupdateEnfNotasEvaluaciones', 'NotaEnfermeriaController@saveupdateEnfNotasEvaluaciones');
    Route::post('k', 'NotaEnfermeriaController@k');
    Route::post('saveupdateEnfNotasPlanes', 'NotaEnfermeriaController@saveupdateEnfNotasPlanes');
    Route::post('saveupdateEnfNotasDiagnosti', 'NotaEnfermeriaController@saveupdateEnfNotasDiagnosti');
    Route::post('destroyAnalisis', 'NotaEnfermeriaController@destroyAnalisis');
    Route::post('destroyPlan', 'NotaEnfermeriaController@destroyPlan');
    Route::post('destroyIntervencion', 'NotaEnfermeriaController@destroyIntervencion');
    Route::post('destroyEvalucion', 'NotaEnfermeriaController@destroyEvalucion');


    Route::apiResource('evoluciones', 'EvolucionController')->parameters([
        'evoluciones' => 'evolucion'
    ]);

    Route::apiResource('solicitudes-insumos', 'SolicitudInsumoController')->parameters([
        'solicitudes-insumos' => 'solicitudInsumo'
    ]);
    Route::get('solicitudes-insumos/{solicitudInsumo}/ticket', 'SolicitudInsumoController@ticket');

    Route::get('kardex-recetas', 'KardexController@recetas');

    Route::apiResource('kardex', 'KardexController')->parameters([
        'kardex' => 'kardex'
    ]);

    Route::apiResource('kardex-registros', 'KardexRegistroController')->parameters([
        'kardex-registros' => 'kardexRegistro'
    ]);


    Route::get('grafica-sv', 'EnfermeriaController@graficaSv');


    Route::apiResource('egresos24', 'Egreso24Controller')->parameters([
        'egresos24' => 'egreso24'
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

    // ---NUEVO
    Route::apiResource('/escaladetalle', 'EscalaAtencionController')->parameters([
        'escaladetalle' => 'escaladetalle'
    ]);
    
    Route::get('escaladetalle/{escaladetalle}/generar-pdf', 'EscalaAtencionController@generarPdf');

    Route::get('escaladetalle/historial/{IdAtencion}', 'EscalaAtencionController@historialEscala');

    Route::get('escaladetalle/{escaladetalle}/escalaDownton', 'EscalaAtencionController@escalaDownton');
    Route::get('escaladetalle/{escaladetalle}/escalaHumpty', 'EscalaAtencionController@escalaHumpty');
    Route::get('escaladetalle/{escaladetalle}/escalaNorton', 'EscalaAtencionController@escalaNorton');
    Route::get('escaladetalle/{escaladetalle}/escalaBraden', 'EscalaAtencionController@escalaBraden');
    Route::get('escaladetalle/{escaladetalle}/aldrete', 'EscalaAtencionController@aldrete');
    Route::get('escaladetalle/{escaladetalle}/escalaBPS', 'EscalaAtencionController@escalaBPS');
    Route::get('escaladetalle/{escaladetalle}/escalaGlasgow', 'EscalaAtencionController@escalaGlasgow');
    Route::get('escaladetalle/{escaladetalle}/escalaSteward', 'EscalaAtencionController@escalaSteward');
    Route::get('escaladetalle/{escaladetalle}/escalaApgar', 'EscalaAtencionController@escalaApgar');
    Route::get('escaladetalle/{escaladetalle}/escalaSilverman', 'EscalaAtencionController@escalaSilverman');
    Route::get('escaladetalle/{escaladetalle}/escalaCapurro', 'EscalaAtencionController@escalaCapurro');
    Route::get('escaladetalle/{escaladetalle}/escalaEcog', 'EscalaAtencionController@escalaEcog');
    Route::get('escaladetalle/{escaladetalle}/escalaBromage', 'EscalaAtencionController@escalaBromage');
    Route::get('escaladetalle/{escaladetalle}/escalaRamsay', 'EscalaAtencionController@escalaRamsay');
    Route::get('escaladetalle/{escaladetalle}/escalaRichmond', 'EscalaAtencionController@escalaRichmond');
    Route::get('escaladetalle/{escaladetalle}/escalaEva', 'EscalaAtencionController@escalaEva');
    Route::get('escaladetalle/{escaladetalle}/escalaMaddox', 'EscalaAtencionController@escalaMaddox');
    Route::get('escaladetalle/{escaladetalle}/escalaLPP', 'EscalaAtencionController@escalaLPP');
    Route::get('escaladetalle/{escaladetalle}/escalaPIPP', 'EscalaAtencionController@escalaPIPP');
    Route::get('escaladetalle/{escaladetalle}/escalaTiss', 'EscalaAtencionController@escalaTiss');

    Route::get('parametroBh/historial-turno', 'BalanceHidricoDetalleController@historial');
    Route::get('parametroBh/delete', 'BalanceHidricoDetalleController@detalleParametroDelete');
    Route::get('parametroBh/save', 'BalanceHidricoDetalleController@detalleParametroSave');

    //Route::get('camas/transferencias-pendientes', 'GestionCamaController@transferenciasPedientes');


    Route::apiResource('nacimiento', 'NacimientoController')->parameters([
        'nacimiento' => 'nacimiento'
    ]);

    Route::apiResource('turno', 'TurnoController')->parameters([
        'turno' => 'turno'
    ]);
    // CRUD
    Route::apiResource('escalaList', 'EscalaCrudController')->parameters([
        'escalaList' => 'escalaList'
    ]);
    Route::apiResource('subescala', 'SubEscalaController')->parameters([
        'subescala' => 'subescala'
    ]);
    Route::apiResource('subescalarango', 'SubEscalaRangoController')->parameters([
        'subescalarango' => 'subescalarango'
    ]);
    Route::apiResource('camposubescala', 'CampoSubEscalaController')->parameters([
        'camposubescala' => 'camposubescala'
    ]);
    Route::apiResource('valorcampo', 'ValorCampoController')->parameters([
        'valorcampo' => 'valorcampo'
    ]);

   /// ANTECEDENTES
    Route::post('guardar-datosPatologicos', 'AntecedentesObstetricosController@registrarDatosPatologicos');
    Route::get('obtener-datos/{idAtencion}/{idPaciente}', 'AntecedentesObstetricosController@obtenerDatosPatologicos');
    Route::post('guardar-datosFisiologicos', 'AntecedentesObstetricosController@registrarDatosFisiologicos');
    Route::post('guardar-datosGenerales', 'AntecedentesObstetricosController@registrarDatosGeneralesPaciente');
    Route::post('guardar-datosObstetricos', 'DatosObstetricosController@registrarDatosObstetricos');
    Route::get('obtener-datosObstetricos/{idAtencion}', 'DatosObstetricosController@obtenerDatosObstetricos');
    Route::post('guardar-datosAnamnesis', 'NotaEnfermeriaController@registrarDatosAnamnesis');
    Route::get('obtener-datosAnamnesis/{idAnamnesis}', 'NotaEnfermeriaController@obtenerDatosAnamnesis');
    Route::get('obtener-datosFetos/{idObjetivo}', 'NotaEnfermeriaController@obtenerDatosFetos');



});
