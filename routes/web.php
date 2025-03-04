<?php

use App\Http\Controllers\CondicionTrabajoController;
use Illuminate\Support\Facades\Route;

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
/*
DB::listen(function($e){
    echo($e->sql);
});*/

Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index'])->middleware('watch.logs');

Route::get('/test', 'TestController@index');
Route::get('/dev', 'TestController@index');

Route::view('fua', 'consultaexterna::fua');


//Paginas
//Route::get('resultados', 'Resultados\PageController@index')->middleware('guest');
Route::get('/', 'HomeController@welcome')->middleware('guest');
Route::post('me/activity-log', 'HomeController@activity');
Route::post('me/activity-log-sgp', 'HomeController@activityINSGP');
Route::get('cache/clear', 'CacheController@clear');
Route::get('phpinfo', 'CacheController@phpInfo');
Route::get('numberformat', function () {
    $decimal = 0;
    $value = 35;
    $f = new NumberFormatter("es", NumberFormatter::SPELLOUT);
    $decimal = str_pad($decimal, 2, '0', STR_PAD_LEFT);
    return strtoupper($f->format($value)) . " CON $decimal/100";
});
//Route::get('mantenimiento/prestacion-sis', 'Mantenimiento\PrestacionSisController@clonar');

//Laboratorio
// Route::group(['prefix' => 'laboratorio', 'namespace' => 'Laboratorio'], function () {
//     Route::get('orden/resultado/consolidado/{idcuenta}', 'OrdenLaboratorioController@ExportByCuenta')->middleware('auth');
//     Route::get('orden/resultado/exportar/{orden}', 'OrdenLaboratorioController@ExportPDF')->middleware('auth');
//     Route::get('orden/resultado/exportar/{orden}/{area}', 'OrdenLaboratorioController@ExportPDFPorArea')->middleware('auth');
//     Route::get('orden/resultado/custom-reports', 'OrdenLaboratorioController@CustomReports')->middleware('auth');
//     Route::get('orden/resultado/revisar/{orden}', 'OrdenLaboratorioController@visualizarResultadosPDF');
//     Route::get('orden/informe/custom-reports', 'OrdenLaboratorioController@ExportExcel')->middleware('auth');
//     Route::get('prueba/{orden}', 'OrdenLaboratorioController@prueba');
    Route::get('laboratorio/reports/orden/resultados/area-servicio/custom-reports', 'laboratorio\ReportsController@ResultadosPorAreaServicio')->middleware('auth');
//     Route::get('reports/examenes-by-paciente', 'ReportsController@examenesByPaciente')->middleware('auth');
// });

// Authentication Routes...
Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
//Route::post('login', 'Auth\LoginController@login');
Route::post('logout', 'AuthenticateController@logout')->name('logout')->middleware('auth');
//Ruta para cambiar contraseña
Route::post('acount/update', 'AuthenticateController@update')->middleware('auth');

// Registration Routes...
Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
Route::post('register', 'Auth\RegisterController@register');

//Personal routes
Route::post('/login', 'AuthenticateController@login');
Route::get('/authenticate/me', 'AuthenticateController@me');

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/spa', 'SpaController@index')->name('spa.index');
Route::get('/common/sistema/logos', 'SpaController@getLogos')->name('logos');

Route::get('/spa/{any}', 'SpaController@index')->name('spa')->where('any', '.*');


Route::group(['prefix' => 'quirurgico', 'namespace' => 'Quirurgico'], function () {
    //Route::get('prueba', 'PruebaController@prueba');
});

Route::group(['prefix' => 'comprobantes', 'namespace' => 'Facturacion'], function () {
    Route::get('enviar/serv/{idCajaComprobantePago}', 'IntegracionFacturacionController@newInvoice');
    Route::get('enviar/farm/{idCajaComprobantePago}', 'IntegracionFacturacionFarmaciaController@newInvoice');
    Route::get('anular/{idCajaComprobantePago}', 'IntegracionFacturacionController@voidInvoice');
    Route::get('summaries-status/{idCajaComprobantePago}', 'IntegracionFacturacionController@SummariesStatus');
    Route::get('procesar/anulaciones', 'IntegracionFacturacionController@procesarAnulacionComprobantes');
});

// Route::get('items/{idEmpleado}', 'Laboratorio\AutorizacionController@permisos');

//Laboratorio
Route::group(['prefix' => 'reports', 'namespace' => 'Report'], function () {
    Route::get('hc/solicitadas', 'ArchivoClinicoController@searchReport')->middleware('auth');
});

Route::group(['prefix' => 'hc', 'namespace' => 'HC'], function () {
    Route::group(['prefix' => 'solicitadas'], function () {
        Route::get('records', 'SolicitadoController@records');
        Route::get('filter', 'SolicitadoController@filters');
        Route::get('{type}', 'SolicitadoController@donwload');
        Route::post('notificacionVencidos', 'SolicitadoController@movimientosVencidos');
    });
    Route::group(['prefix' => 'movimientos'], function () {
        Route::get('records', 'MovimientoController@records');
        Route::get('filter', 'MovimientoController@filters');
        Route::get('{type}', 'MovimientoController@donwload');
        Route::post('notificacionVencidos', 'MovimientoController@movimientosVencidos');
        // Route::get('recordsMov', 'MovimientoController@records');
        Route::apiResource('recordsMov', 'MovimientoController');
    });
});

Route::get('fua/{atencion}/print', 'FuaController@print');


Route::group(['prefix' => 'buscar'], function () {
    Route::get('medicos', 'BuscarController@searchMedicos');
    Route::get('servicios', 'BuscarController@searchServicios');
    Route::get('establecimientos', 'BuscarController@searchEstablecimientos');
    Route::get('camas-disponibles', 'BuscarController@searchCamasDisponibles');
    Route::get('diagnosticos', 'BuscarController@searchDiagnosticos');
    Route::get('pacientes', 'BuscarController@buscarPacientes');
    Route::get('medicos', 'BuscarController@buscarMedicos');
    Route::get('enfermeros', 'BuscarController@buscarEnfermeros');//Se agrego
    Route::get('paciente', 'BuscarController@searchPaciente');
    Route::get('ubigeo', 'BuscarController@searchUbigeo');
    Route::get('medicamentos', 'BuscarController@searchMedicamentos');
    Route::get('procedimientos', 'BuscarController@searchProcedimientos');
    Route::get('medicamentos/precios', 'BuscarController@searchMedicamentosPrecios');
    Route::get('medicamentos/saldos', 'BuscarController@searchMedicamentosSaldos');
    Route::post('medicamentos/precios-saldos-dinamic', 'BuscarController@searchMedicamentosPreciosSaldosDinamic');
    Route::get('persona', 'BuscarController@searchPersona');

    Route::get('identidad', 'BuscarController@buscarIdentidad');

    Route::get('filiacion-sis', 'BuscarController@consultaFiliacionSis');
    Route::get('procedimientos-precios-sis', 'BuscarController@searchProcedimientosPreciosSIS');

    Route::get('persona-reniec', 'BuscarController@personaReniec');
    Route::get('consulta-reniec', 'BuscarController@consultaReniec');
    Route::get('consulta-reniec-pdf', 'BuscarController@consultaReniecPdf');


    Route::get('catalogo/servicios', 'BuscarController@buscarCatalogoServicios');
    Route::get('catalogo/medicamentos', 'BuscarController@buscarCatalogoMedicamentos');
    Route::get('catalogo/paquetes', 'BuscarController@buscarCatalogoPaquetes');


    Route::get('dx', 'BuscarController@buscarDx');
    Route::get('empleado', 'BuscarController@buscarEmpleado');

});

Route::group(['prefix' => 'buscarV2'], function () {

    Route::get('enfermeros', 'BuscarController@buscarEnfermeros');//Se agrego

    Route::get('diagnosticos', 'BuscarV2Controller@diagnosticos');

    Route::get('catalogo/medicamentos', 'BuscarV2Controller@catalogoMedicamentos');
    Route::get('catalogo/paquetes-medicamentos', 'BuscarV2Controller@catalogoPaquetesMedicamentos');

    Route::get('catalogo/servicios', 'BuscarV2Controller@catalogoServicios');
    Route::get('catalogo/paquetes-servicios', 'BuscarV2Controller@catalogoPaquetesServicios');

    Route::get('medicos', 'BuscarV2Controller@medicos');

    Route::get('catalogo/insumos', 'BuscarV2Controller@catalogoInsumos');

    Route::get('ies', 'BuscarV2Controller@ies');
    Route::get('ipress', 'BuscarV2Controller@ipress');
});

Route::group(['prefix' => 'api/sis', 'namespace' => 'SSis'], function () {
    Route::post('filiacion/buscarNroContrato', 'SisFiliacionController@buscarNroContrato');
});

// Route::get('common','CommonController@index'); // se movio al modulo Common

// Route::get('solicitudes-interconsulta', '\Modules\Emergencia\Http\Controllers\InterconsultaController@solicitudes');
// Route::get('interconsultas/{interconsulta}/info', '\Modules\Emergencia\Http\Controllers\InterconsultaController@info');
// Route::put('interconsultas/{interconsulta}/respuesta', '\Modules\Emergencia\Http\Controllers\InterconsultaController@updateRespuesta');

Route::group(['prefix' => 'supervisor'], function () {
    Route::get('tokens', 'Auth\TokenController@tokens');
    Route::post('tokens', 'Auth\TokenController@store');
    Route::delete('tokens/{id}', 'Auth\TokenController@destroy');
});

//Facturacion
include __DIR__ . '/modules/FacturacionRoute.php';
include __DIR__ . '/modules/MigracionTarifarioRoute.php';
include __DIR__ . '/modules/OxigenoRouteWeb.php';
include __DIR__ . '/modules/ConsultaExternaRouteWeb.php';
include __DIR__ . '/modules/EmergenciaRouteWeb.php';
