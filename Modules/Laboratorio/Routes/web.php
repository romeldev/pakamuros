<?php

use Illuminate\Support\Facades\Route;

Route::get('laboratorio/generate_img', 'LaboratorioController@generateWatermark');
Route::group(['prefix' => 'laboratorio', 'middleware' => 'auth'], function () {

    Route::group(['prefix' => 'reports', 'namespace' => 'Reports'], function () {

        Route::group(['prefix' => 'produccion'], function () {

            //Producción por servicio de laboratorio
            Route::group(['prefix' => 'servicio'], function () {
                Route::get('filter', 'ProductionPerServiceController@filter');
                Route::get('records', 'ProductionPerServiceController@records');
                Route::get('excel', 'ProductionPerServiceController@excel');
            });

            //Producción por servicio de laboratorio
            Route::group(['prefix' => 'diaria'], function () {
                Route::get('filter', 'ProduccionDiariaController@filter');
                Route::get('records', 'ProduccionDiariaController@records');
                Route::get('excel', 'ProduccionDiariaController@excel');
            });
        });

        //Atenciones de laboratorio
        Route::group(['prefix' => 'atenciones'], function () {
            Route::get('filter', 'AtencionDiariaController@filter');
            Route::get('records', 'AtencionDiariaController@records');
            Route::get('excel', 'AtencionDiariaController@excel');
        });

        Route::get('consolidado-mensual-by-paciente', 'ConsolidadoMensualController@ConsolidadoExamenesPaciente');
        Route::get('consumo_cuenta', 'ConsumoCuenta@ConsumoCuenta');
    });
    Route::group(['prefix' => 'common'], function () {
        Route::post('buscar-orden-servicio-fechas', 'LabCommonController@BuscarOrdenServicioPorFechas');
        Route::post('buscar-orden-servicio-fechas-comprobante', 'LabCommonController@BuscarOrdenServicioPorFechasComprobante');
        Route::post('buscar-detalle-orden', 'LabCommonController@BuscarDetalleOrdenAnatomiaPato');
        Route::post('buscar-resultado-orden', 'LabCommonController@BuscarPruebaTieneResultado');
        Route::post('buscar-comprobantes-por-nro-serie', 'LabCommonController@BuscarComprobantesPorNroSerie');
        Route::post('buscar-paciente-por-id', 'LabCommonController@searchPacientePorId');
        Route::post('buscar-detalles-recetas', 'LabCommonController@BuscarRecetasConCabeceraYdetalleSoloCpt');
        Route::post('listar-pruebas-select', 'LabCommonController@listarPruebas');
        Route::post('listar-tipos-financiamiento-farmacia', 'LabCommonController@listarTiposFinanciamientoFarmacia');
        Route::post('listar-registran-orden', 'LabCommonController@listarRegistranOrden');
        Route::post('listar-medico-solicita', 'LabCommonController@listarMedicoSolicita');
        Route::post('listar-tipos-numeracion-historia', 'LabCommonController@listarTiposNumeracionHistoria');
        Route::post('atenciones-selecionar-por-cuenta', 'LabCommonController@atencionesSelecionarPorCuenta');
        Route::post('registrar-orden', 'LabCommonController@registrarOrden');
        Route::get('/', 'CommonController@index');
    });

    Route::get('buscar/caja-comprobante', 'LaboratorioController@BuscarComprobantesPorNroSerie');
    Route::get('activity-log/orden/records', 'LaboratorioController@ActivityInOrden');
    Route::get('pruebas/resultados-previos', 'v1\PruebaController@getResultadosPrevios');
    Route::post('reporte/filtro-atenciones-paciente', 'LaboratorioController@filtroAtencionesporPaciente');
    Route::get('fix-edad', 'v1\PruebaController@fixedad');

    Route::group(['prefix' => 'examen'], function () {
        Route::get('interfaz/fecth_resultados/{examen}', "InterfazadoController@fecth_resultados");
    });

    Route::apiResource('cargafuas', 'CargaFuaController');
    Route::get('carga-fuas', "CargaFuaController@index");
    Route::get('listar-examenes-plantillas', "CargaFuaController@getExamenesPlantillas");
});



Route::group(['prefix' => 'lab', 'middleware' => 'auth', 'namespace' => 'v1'], function () {
    Route::get('orden/test', 'OrdenController@test');
    Route::get('orden/fix', 'OrdenController@fix');
    Route::apiResource('orden', 'OrdenController')->only(['index', 'show', 'store', 'destroy']);
    Route::apiResource('orden/examen', 'ExamenController')->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['examen' => 'examen']);
    Route::post('orden/asociar-pago', 'OrdenController@asociarPago');
    Route::put('orden/examen/validar/{examen}', 'ExamenController@validar');
    Route::delete('orden/examen/validar/{examen}', 'ExamenController@rmValidar');
    Route::put('orden/examen/verificar/{examen}', 'ExamenController@verificar');
    Route::delete('orden/examen/verificar/{examen}', 'ExamenController@rmVerificar');
    Route::put('orden/examen/interfaz/{examen}', 'ExamenController@interfaz');

    //PLANTILLAS
    Route::group(['prefix' => 'plantilla'], function () {
        Route::apiResource('prueba', 'PruebaPlantillaController')->only(['index', 'show', 'store', 'update', 'destroy']);
        Route::apiResource('examen', 'ExamenPlantillaController')->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['examen' => 'examen']);
    });
});
