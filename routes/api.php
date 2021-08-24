<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
/*
DB::listen(function($e){
    echo($e->sql);
});*/

Route::group(['namespace' => 'Laboratorio'], function () {
    Route::group(['prefix' => 'laboratorio'], function () {
        Route::post('orden', 'OrdenLaboratorioController@index');
        Route::post('orden-recogida/store', 'OrdenRecogidaController@store');
        Route::post('orden-recogida/recogieron-list', 'OrdenRecogidaController@recogieronList');
        Route::post('orden/incomplete-list', 'OrdenLaboratorioController@incompleteList');
        Route::post('orden/store', 'OrdenLaboratorioController@store');
        Route::post('orden/buscar', 'OrdenLaboratorioController@buscar');
        Route::post('orden/buscar-previas', 'OrdenLaboratorioController@buscarPrevias');
        Route::post('orden/eliminar', 'OrdenLaboratorioController@delete');
        Route::post('orden/completar', 'OrdenLaboratorioController@completarOrden');
        Route::post('examen/completar', 'OrdenLaboratorioController@completarExamen');
        //Areas Laboratorio
        Route::post('areas/listar-select', 'AreaLaboratorioController@listar');
        //Examenes without pruebas
        Route::post('examen-plantilla/listar-without-pruebas-por-id-orden', 'ExamenPlantillaController@listarPorIdOrdenLaboratorio');
        Route::post('examen-plantilla/listar-without-id-orden', 'ExamenPlantillaController@listarSinExamenesDeOrdenLaboratorio');
        //Actualizar estado impresion
        Route::post('orden/estado/impreso','OrdenLaboratorioController@cambiarEstadoImpresion');
        //Editar examenes de una orden
        Route::post('editar/examenes','OrdenLaboratorioController@editarExamenes');
        //Examenes
        Route::post('orden/examen/validar/{examen}', 'ExamenController@validarExamen');
        Route::post('orden/examen/verificar/{examen}', 'ExamenController@verificarExamen');
        //Items de plantilla de examen
        Route::post('prueba/list-pluck', 'PruebaController@listPluck');
        //rEPORTES
        Route::get('reporte/last-eight-week', 'ReportsController@lastEightWeekReport');
        Route::post('reporte/filtro-examenes-paciente', 'ReportsController@filtroExamenesporPaciente');
        Route::post('reporte/meses-ordenes-paciente', 'ReportsController@filtrarMesesPorOrdenesPaciente');
    });
    //Examenes
    Route::post('examen/listar-por-id-orden', 'ExamenController@listarConPruebasPorIdOrdenLaboratorio');
    //recursos
    Route::post('paciente/buscar', 'PacienteController@buscar');
    Route::post('paciente/buscar-param', 'PacienteController@buscarParam');
    Route::post('paciente/listar-all-select', 'PacienteController@listAllSelect');
    Route::post('medico/listar', 'MedicoController@listar');
    Route::post('diagnostico/buscar', 'DiagnosticoController@buscar');
    Route::post('personal/listar-select', 'PersonalController@listarSelect');
    Route::post('personal/listar-all-select', 'PersonalController@listarAllSelect');
    Route::post('personal/', 'PersonalController@index');
    Route::post('personal/store', 'PersonalController@store');
    Route::post('personal/update', 'PersonalController@update');
    //Tipos Financiamiento
    Route::post('tipos-financiamiento/listar-select', 'TipoFinanciamientoController@listarSelect');
    //Fuentes Financiamiento
    Route::post('fuentes-financiamiento/listar-select', 'FuenteFinanciamientoController@listarSelect');

    Route::post('procedencias/listar-select', 'ProcedenciaController@listarSelect');
    Route::post('procedencias/listar-por-id-servicio', 'ProcedenciaController@buscarPorIdServicio');
    Route::post('servicios/listar', 'ServicioController@listar');
    Route::post('servicios/listar-por-procedencia-select', 'ServicioController@listarPorIdProcedenciaSelect');
    Route::post('tipos-sexo/listar-select', 'TipoSexoController@listarSelect');
    //Plantillas de examen
    Route::post('examen-plantillas/', 'ExamenPlantillaController@index');
    Route::post('examen-plantillas/listar-select', 'ExamenPlantillaController@listarSelect');
    Route::post('examen-plantillas/listar-padres-select', 'ExamenPlantillaController@listarPadreSelect');
    Route::post('examen-plantillas/store', 'ExamenPlantillaController@store');
    Route::post('examen-plantillas/update', 'ExamenPlantillaController@update');
    Route::post('examen-plantillas/sincronizarItems', 'ExamenPlantillaController@sincronizarItems');
    //Items de plantilla de examen
    Route::post('prueba', 'PruebaController@index');
    Route::post('prueba/listar-por-id-examen-plantilla-select', 'PruebaController@listarPorIdExamenplantilla');
    Route::post('prueba/store', 'PruebaController@store');
    Route::post('prueba/update', 'PruebaController@update');
    //Atenciones
    Route::post('atenciones/buscar-por-id-paciente', 'AtencionController@buscarPorPacienteId');
    Route::get('atenciones/buscar-por-id-paciente', 'AtencionController@buscarPorPacienteId');
    //Route::get('atenciones/buscar-por-id-paciente', 'AtencionController@probar');
});

Route::group(['prefix' => 'sis', 'namespace' => 'SSis'], function () {
    Route::post('filiacion/tiposformatos', 'SisFiliacionController@comboTipoFormatoSIS');
    Route::post('filiacion/buscarNroDocumento', 'SisFiliacionController@buscarNroDocumento');
    Route::post('filiacion/buscarNroContrato', 'SisFiliacionController@buscarNroContrato');
    Route::post('filiacion/programar_mantenimiento', 'SisFiliacionController@programarMantenimiento');
    Route::post('filiacion/mantenimiento_individual', 'SisFiliacionController@mantenimientoIndividual');
    Route::post('filiacion/store', 'SisFiliacionController@store');
});

Route::group(['prefix' => 'cqx', 'namespace' => 'Quirurgico'], function () {
    Route::post('fac-catalogo-servicios/buscar', 'FactCatalogoServicioController@listar');
    Route::post('cirujano/listar', 'CirujanoController@listar');
    Route::post('procedencias/listar-select', 'ProcedenciaController@listarSelect');
    Route::post('servicios/listar-por-procedencia-select', 'ServicioController@listarPorIdProcedenciaSelect');
    Route::post('asistentes/listar', 'AsistenteController@listar');
    Route::post('atenciones/buscar-por-id-paciente', 'AtencionController@buscarPorPacienteId');
    Route::post('solicitud/sala-operaciones', 'SolicitudSalaOperacionesController@store');
    Route::post('fuentes-financiamiento/listar-select', 'FuenteFinanciamientoController@listarSelect');
});

Route::group(['prefix' => 'mantenimiento', 'namespace' => 'Mantenimiento'], function () {
    Route::post('empleados/listar', 'EmpleadoController@listar');
    Route::post('empleados/buscar', 'EmpleadoController@buscar');
    Route::post('catalogo-servicio/upload', 'CatalogoServicioController@uploadCsv');
});

Route::group(['prefix' => 'resultados', 'namespace' => 'Resultados'], function () {
    Route::post('laboratorio/buscar', 'LaboratorioController@buscar');
    Route::post('procedencias/listar-select', 'ProcedenciaController@listarSelect');
    Route::post('servicios/listar-por-procedencia-select', 'ServicioController@listarPorIdProcedenciaSelect');
});
Route::group(['prefix' => 'log'], function () {
    Route::post('store/disconnected', 'LogController@storeDisconnected');
});

include __DIR__ . '/modules_api/OxigenoRoute.php';
include __DIR__ . '/modules_api/ConfiguracionRoute.php';
include __DIR__ . '/modules_api/CajaRoute.php';
include __DIR__ . '/modules_api/ConsultaExternaRoute.php';
include __DIR__ . '/modules_api/EmergenciaRoute.php';

include __DIR__ . '/modules_api/AnatomiaPatologicaRoute.php';
include __DIR__ . '/modules_api/SoporteRoute.php';
include __DIR__ . '/modules_api/InventarioRoute.php';
include __DIR__ . '/modules_api/FarmaciaRoute.php';
include __DIR__ . '/modules_api/HospitalizacionRoute.php';
