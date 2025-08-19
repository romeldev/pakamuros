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

use App\Http\Controllers\FactCatalogoPaqueteController;
use Modules\Common\Http\Controllers\CommonController;

Route::prefix('common')->group(function() {
    Route::get('/', 'CommonController@index');
    Route::get('/imagenes', 'ImagenesController@index');

    Route::post('/terminal', 'TerminalController@index');

    // RECETAS FARMACIA
    Route::apiResource('/receta-servs', 'RecetaServController');
    Route::get('/receta-servs/{recetaServ}/ticket', 'RecetaServController@ticket');

    // RECETAS EXAMENES
    Route::apiResource('/receta-farms', 'RecetaFarmController');
    Route::get('/receta-farms/{recetaFarm}/ticket', 'RecetaFarmController@ticket');
    Route::get('/receta-farms/{recetaFarm}/prescripcion', 'RecetaFarmController@prescripcion');
    Route::get('/receta-farms/{recetaFarm}/indicaciones', 'RecetaFarmController@formatoIndicaciones');
    Route::get('/receta-farms/{recetaFarm}/receta', 'RecetaFarmController@receta');

    Route::get('/receta-psico/{codigo}', 'RecetaFarmController@reporteRecetaPsico');



    // INTERCONSULTAS


    Route::get('/interconsultas/solicitudes', 'InterconsultaController@solicitudes');
    Route::apiResource('/interconsultas', 'InterconsultaController');

    Route::get('/interconsultas/{interconsulta}/ticket', 'InterconsultaController@ticket');
    Route::get('/interconsultas/{interconsulta}/report', 'InterconsultaController@report');
    Route::put('/interconsultas/{interconsulta}/respuesta', 'InterconsultaController@saveRespuesta');
    Route::get('/interconsultas/especialidades/programadas', 'InterconsultaController@especialidadesProgramadas');
    Route::get('/interconsultas/{interconsulta}/info', 'InterconsultaController@info');
    Route::get('/interconsultas/{interconsulta}/formato', 'InterconsultaController@formato');


    Route::get('/interconsultas/buscar/especialistas', 'InterconsultaController@buscarEspecialistas');
    Route::put('/interconsultas/{interconsulta}/especialista', 'InterconsultaController@asignarEspecialista');
    
    
    Route::get('/interconsultas/solicitudes/{interconsulta}', 'InterconsultaSolicitudController@show');

    Route::apiResource('/interconsulta-diagnosticos', 'InterconsultaDiagnosticoController')
        ->parameters(['interconsulta-diagnosticos   ' => 'interconsultaDiagnostico'])
        ->only(['store']);


    Route::apiResource('solicitudes-procedimientos', 'SolicitudProcedimientoController')
        ->parameters(['solicitudes-procedimientos' => 'solicitudProcedimiento']);
    Route::apiResource('solicitudes-procedimientos-cab', 'SolicitudProcedimientoCabController')
        ->parameters(['solicitudes-procedimientos-cab' => 'solicitudProcedimientoCab']);

    Route::get('solicitudes-procedimientos/{solicitudProcedimiento}/ticket', 'SolicitudProcedimientoController@ticket');


    Route::get('/search/medicamentos-paquetes', 'SearchController@medicamentosPaquetes');
    Route::get('/search/servicios-paquetes', 'SearchController@serviciosPaquetes');

    Route::get('/select/establecimientos', 'SelectController@establecimientos');
    Route::get('/select/departamentos', 'SelectController@departamentos');
    Route::get('/select/procedimientos', 'SelectController@procedimientos');
    Route::get('/search/{func}', 'SearchController@index');
    Route::post('/search/consultaSis', 'SearchController@consultaSis');
    Route::post('/search/consultaReniec', 'SearchController@consultaReniec');
    Route::post('/search/colegio-medico', 'SearchController@colegioMedico');

    Route::get('/search/diagnosticos', 'SearchController@diagnosticos');





    Route::prefix('seguridad')->group(function() {

        Route::apiResource('roles', 'RolController')->parameters(['roles' => 'rol']);
        Route::apiResource('empleados', 'EmpleadoController')->parameters(['empleados' => 'empleado']);
        Route::post('empleados/buscar/datos', 'EmpleadoController@buscarDatos');
        Route::get('empleados/reporte/general', 'EmpleadoController@reporteGeneral');
        Route::get('empleados/consulta/identidad', 'EmpleadoController@consultaIdentidad');

    });

    Route::prefix('catalogo')->group(function() {
        Route::get('paquetes', 'CatalogoController@catalogoPaquetes');
    });

    //  FILE ATENCION
    Route::apiResource('/atencion-file', 'AtencionFileController')->only(['index','store', 'show', 'destroy']);

    Route::apiResource('catalogo-bienes-insumos', 'CatalogoBienInsumoController')
        ->parameters(['catalogo-bienes-insumos' => 'catalogoBienInsumo']);

    Route::apiResource('catalogo-servicios', 'CatalogoServicioController')
        ->parameters(['catalogo-servicios' => 'catalogoServicio']);

    Route::apiResource('parametros', 'ParametroController')
        ->parameters(['parametros' => 'parametro']);
    // UPS
    Route::apiResource('/ups','UpsDepartamentoHospitalController')
    ->parameters(['ups' => 'UpsDepartamentoHospital']);

    Route::apiResource('/gestioncamas','GestionCamasController')
    ->parameters(['gestioncamas' => 'gestioncama']);
    Route::get('/camas-por-servicio', 'GestionCamasController@camasPorServicio');
    Route::post('/gestioncamas/generarCorte', 'GestionCamasController@generarCorte');
    Route::apiResource('/cortecama','CorteCamaController')
    ->parameters(['cortecama' => 'cortecama']);
    Route::get('cortecama/excel/{cortecama}/generar-excel', 'CorteCamaController@excel');
    Route::get('cortecama/pdf/{cortecama}/generar-pdf', 'CorteCamaController@generarPdf');

    Route::get('/camas-detalle/{idServicio}', 'GestionCamasController@detalleCamasPorServicio');
    Route::get('/histmovimientos', 'GestionCamasController@historialMovimientos');
    Route::get('/gestioncamas/{id}/movimientos', 'GestionCamasController@historialDetallado');


    Route::apiResource('/camasprestamo','GestionCamasPrestamoController')
    ->parameters(['camasprestamo' => 'camasprestamo']);

    Route::apiResource('/departamento','DepartamentoHospitalController')
    ->parameters(['departamento' => 'UpsDepartamentoHospital']);

    Route::apiResource('/servicio','ServicioController')
    ->parameters(['servicio' => 'servicio']);
    Route::apiResource('/servcicioCE','EspecialidadCEController');
    Route::apiResource('/catalogoServicio','CatalogoServicioController');
    Route::apiResource('/ups','UpsDepartamentoHospitalController');
    Route::apiResource('/punto-carga', 'PuntoCargaController')
            ->parameters(['punto-carga' => 'puntoCarga']);
    Route::apiResource('/producto-plan', 'TipoFinanciamientoController')
            ->parameters(['producto-plan' => 'tipoFinanciamiento']);
    Route::apiResource('/fuente-financiamiento', 'FuenteFinanciamientoController')
            ->parameters(['fuente-financiamiento' => 'fuenteFinanciamiento']);


    Route::get('/sistema','SistemaController@show');
    Route::put('/sistema/general','SistemaController@updateGeneral');
    Route::put('/sistema/logos','SistemaController@updateLogos');
    Route::put('/sistema/consulta-sis','SistemaController@updateConsultaSis');
    Route::put('/sistema/facturacion','SistemaController@updateFacturacion');
    Route::put('/sistema/soasis','SistemaController@updateSoasis');
    Route::put('/sistema/reniec','SistemaController@updateReniec');
    Route::put('/sistema/refcon','SistemaController@updateRefcon');
    Route::put('/sistema/pkcenter','SistemaController@updatePkCenter');
    Route::put('/sistema/arfsis','SistemaController@updateArfsis');
    Route::put('/sistema/diabetes','SistemaController@updateDiabetes');
    Route::put('/sistema/migraciones','SistemaController@updateMigraciones');
    Route::put('/sistema/HISMINSA','SistemaController@updateHisMinsa');
    Route::put('/sistema/firma','SistemaController@updateFirma');

    Route::get('/sistema/check-updates','SistemaController@checkUpdates');
    Route::post('/sistema/make-updates','SistemaController@makeUpdates');

    Route::get('/sistema/parametros','SistemaController@parametros');
    Route::put('/sistema/parametros/{parametro}','SistemaController@updateParametro');

    // Route::post('/medicamentos', [CommonController::class, 'getMedicamentosPorPuntoCarga']);

    Route::apiResource('/consultorios','ConsultorioController')
        ->parameters(['consultorios' => 'consultorio']);

        Route::apiResource('/establecimientos','EstablecimientoController')
        ->parameters(['establecimientos' => 'establecimientos']);

        Route::apiResource('/departamentos','DepartamentoHospitalController')
        ->parameters(['departamentos' => 'departamentos']);


    Route::apiResource('/tipos-empleados','TipoEmpleadoController')
        ->parameters(['tipos-empleados' => 'tipoEmpleado']);

    Route::apiResource('/catalogo-especialidades','CatalogoEspecialidadController')
        ->parameters(['catalogo-especialidades' => 'catalogoEspecialidad']);


    Route::apiResource('/auditorias','AuditoriaController')
        ->parameters(['auditorias' => 'auditoria'])
        ->only(['index','show']);

    Route::get('camas','CamaController@index');
    Route::put('camas/{cama}/ocupar','CamaController@ocupar');
    Route::put('camas/{cama}/desocupar','CamaController@desocupar');
    Route::get('camas/recibir/estancias','CamaController@recibirEstancias');
    Route::post('camas/recibir/estancias','CamaController@saveRecibirEstancias');


    Route::apiResource('/condiciontrabajo','CondicionTrabajoController')
    ->parameters(['condiciontrabajo' => 'condiciontrabajo']);

    Route::apiResource('/regimenlaboral','RegimenLaboralController')
    ->parameters(['regimenlaboral' => 'regimenlaboral']);

    Route::apiResource('/tipocargo','TipoCargoController')
    ->parameters(['tipocargo' => 'tipocargo']);

    Route::apiResource('/tipocama','TipoCamaController')
    ->parameters(['tipocama' => 'tipocama']);

    Route::apiResource('/tipodocumento','TipoDocumentoController')
    ->parameters(['tipodocumento' => 'tipodocumento']);

    Route::apiResource('/tipodiagnostico','TipoDiagnosticoController')
    ->parameters(['tipodiagnostico' => 'tipodiagnostico']);

    Route::post('ws/chat', 'ChatController@store')->middleware('auth');


    // 6 nuevos modulos
    Route::apiResource('/estadocomprobante','EstadoComprobanteController')
    ->parameters(['estadocomprobante' => 'estadocomprobante']);

    Route::apiResource('/tipocomprobante','TipoComprobanteController')
    ->parameters(['tipocomprobante' => 'tipocomprobante']);

    Route::apiResource('/tiposorden','TiposOrdenController')
    ->parameters(['tiposorden' => 'tiposorden']);

    Route::apiResource('/cajaturno','CajaTurnoController')
    ->parameters(['cajaturno' => 'cajaturno']);

    Route::apiResource('/cajacaja','CajaCajaController')
    ->parameters(['cajacaja' => 'cajacaja']);

    Route::apiResource('/numerodocumento', 'NumeroDocumentoController');

    Route::put('/numerodocumento/{idCaja}/{idTipoComprobante}', 'NumeroDocumentoController@update');
    Route::delete('/numerodocumento/{idCaja}/{idTipoComprobante}', 'NumeroDocumentoController@destroy');

    // Nuevos modulos 9deagosto
    Route::apiResource('/factcatalogopaquete','FactCatalogoPaqueteController')
     ->parameters(['factcatalogopaquete' => 'factCatalogoPaquete']);

    Route::get('factcatalogopaquete/{idpaquete}/{paquete}', 'PaqueteController@index');
    Route::get('paquete/lista', 'PaqueteController@listaPaquete');

     Route::apiResource('/nuevonuevo','NuevoNuevoController')
     ->parameters(['nuevonuevo' => 'nuevonuevo']);

    Route::post('ws/chat', 'ChatController@store')->middleware('auth');

    // Nuevos Modulos
    Route::apiResource('/upssalud','UpsSaludController')
    ->parameters(['upssalud' => 'upssalud']);

    Route::apiResource('/refcolegios','RefColegiosController')
    ->parameters(['refcolegio', 'refcolegio']);

    Route::apiResource('/hiscolegios','HisColegiosController')
    ->parameters(['hiscolegio', 'hiscolegio']);

    Route::apiResource('/upsigh','UpsSighController')
    ->parameters(['upsigh', 'upsigh']);

    Route::apiResource('/agrupaciones','AgrupacionesController')
    ->parameters(['agrupacione' => 'agrupacione']);

    Route::apiResource('/serviciostua','ServicioTuaController')
        ->parameters(['serviciostua' => 'serviciostua']);
});
