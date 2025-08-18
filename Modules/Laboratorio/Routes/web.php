<?php

use Illuminate\Support\Facades\Route;

Route::get('laboratorio/generate_img', 'LaboratorioController@generateWatermark');
Route::group(['prefix' => 'laboratorio', 'middleware' => 'auth'], function () {

    Route::get('common', 'CommonController@index');
    Route::get('buscar/caja-comprobante', 'LaboratorioController@BuscarComprobantesPorNroSerie');
    Route::get('activity-log/orden/records', 'LaboratorioController@ActivityInOrden');
    Route::get('pruebas/resultados-previos', 'v1\PruebaController@getResultadosPrevios');
    Route::post('reporte/filtro-atenciones-paciente', 'LaboratorioController@filtroAtencionesporPaciente');
    Route::get('fix-edad', 'v1\PruebaController@fixedad');
    Route::get('examen/interfaz/fecth_resultados/{examen}', "InterfazadoController@fecth_resultados");
    Route::apiResource('cargafuas', 'CargaFuaController');
    Route::get('carga-fuas', "CargaFuaController@index");
    Route::get('listar-examenes-plantillas', "CargaFuaController@getExamenesPlantillas");
    Route::group(['prefix' => 'reports', 'namespace' => 'Reports'], function () {
        
        Route::get('examenes', 'ExamenesController@examanes');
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
        Route::get('atenciones', 'AtencionDiariaController@index');
        Route::get('atenciones/export', 'AtencionDiariaController@export');

        Route::get('consolidado-mensual-by-paciente', 'ConsolidadoMensualController@ConsolidadoExamenesPaciente');
        Route::get('consumo_cuenta', 'ConsumoCuenta@ConsumoCuenta');
    });
});


Route::group(['prefix' => 'lab', 'middleware' => 'auth'], function () {
    Route::get('common', 'CommonController@index');

    Route::group(['namespace' => 'v1'], function () {
        Route::apiResource('orden', 'OrdenController')->only(['index', 'show', 'store', 'update', 'destroy']);
        Route::apiResource('orden-recoge', 'OrdenRecogeController')->only(['index', 'store'])->parameter('orden-recoge', 'orden');
        Route::get('orden/export/{orden}', 'OrdenController@export');
        Route::get('orden/export/custom-reports', 'OrdenController@CustomReports');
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

    //REPORTS
    Route::group(['prefix' => 'reporte', 'namespace' => 'Reports'], function () {
        Route::get('resultados', 'ResultadosController@export');
        Route::get('produccion_area', 'ProduccionPorAreaController@produccionPorAreaExcel');
        Route::get('consolidado', 'ResultadosController@data');
    });
});
