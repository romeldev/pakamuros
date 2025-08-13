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
use Modules\ArchivoClinico\Http\Controllers\MovimientoHCController;

Route::prefix('archivoclinico')->group(function () {
    Route::get('atenciones/{atencion}', 'CommonController@atencion');
    Route::get('common', 'CommonController@index');

    Route::prefix('repositorio')->group(function () {
        Route::get('antiguas/stream', 'RepoAntiguasController@stream');
        Route::resource('antiguas', RepoAntiguasController::class);
        Route::get('informatizado/stream', 'RepoInformatizadoController@stream');
        Route::resource('informatizado', RepoInformatizadoController::class);
    });

    Route::resource('archivero', ArchiveroController::class);
    Route::resource('cita-asignada', CitaAsignadaController::class);
    Route::post('cita-asignada/motivo', 'CitaAsignadaController@motivoStore');
    // Route::group(['prefix' => 'archivero'], function () {
    //     Route::get('filter', 'ArchiveroController@filter');
    //     Route::get('', 'ArchiveroController@records');
    // });

    Route::apiResource('movimiento-hc', 'MovimientoHCController'); //cambiar aqui
    Route::get('cita-asignada-list','MovimientoHCController@listCitasAsignadasFilter');// MovimientoHCController::class, 'listCitasAsignadasFilter');
    //Route::get('hospitalizacion-list','MovimientoHCController@listHospitalizacionFilter');
    Route::get('devolucion-hc','MovimientoHCController@devolucionHc');
    Route::get('movimiento-generico','MovimientoHCController@movimientoGenerico');
    Route::get('hc-last','MovimientoHCController@hcLast');
    Route::post('empleado-busq','MovimientoHCController@listEmpleadoFilter');

    Route::apiResource('archivero-hc','ArchiveroHCController');
    Route::get('archivero-servicio','ArchiveroHCController@archiveroServicios');
    Route::get('archivero-servicio-all','ArchiveroHCController@archiveroServiciosAll');

    Route::get('pacientes/{paciente}/hoja-filiacion','PacienteController@hojaFiliacion');

    Route::get('pacienteNN', 'PacienteNNController@buscarPacienteNN');
    Route::get('paciente-asignado', 'PacienteNNController@buscarPacientePorHc');
    Route::post('asignar-cuenta', 'PacienteNNController@asignarCuenta');

    Route::get('seguimiento', 'SeguimientoController@listHistoriaClinica');
    Route::get('seguimiento/paciente', 'SeguimientoController@getPaciente');

    Route::post('historial', 'HistorialController@searchHistorial');

});
