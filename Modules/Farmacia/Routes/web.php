<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'farmacia'], function () {
    Route::get('common', 'CommonController@index');
    Route::get('buscar-catalago', 'CommonController@insumos_filtro');


    Route::group(['prefix' => 'reporte'], function () {
        Route::get('ici_diario', 'FarmaciaReporteController@reporte_ici_diario');
        Route::get('ici_mensual', 'FarmaciaReporteController@reporte_ici_mensual');
        Route::get('saldo_almacen', 'FarmaciaReporteController@reporte_saldo_almacen');
        Route::get('consumo_paciente', 'FarmaciaReporteController@reporte_consumo_paciente_pdf');
        Route::get('saldo-detallado', 'FarmaciaReporteController@reporteSaldoDetallado');
        Route::get('saldo-detallado/excel', 'FarmaciaReporteController@reporteSaldoDetalladoExcel');
        Route::get('buscar-producto', 'FarmaciaReporteController@buscarProducto');
    });

    // Peticiones asociadas a reportes
    Route::group(['prefix' => 'reportes', 'namespace' => 'Reportes'], function () {

        Route::get('consumo_cuenta', 'ConsumoCuentaController@pdf');
        // Peticiones asociadas a reporte notas salida por
        // Peticiones asociadas a reportes
        Route::group(['prefix' => 'nota_salida'], function () {
            Route::get('filter', 'NotaSalidaController@filter');
            Route::get('records', 'NotaSalidaController@records');
            Route::get('{type}', 'NotaSalidaController@download');
            // Peticiones asociadas a reporte notas salida por
        });

        // Peticiones asociadas a reporte IXI Mensual (Requiere usuario logueado)
        Route::group(['prefix' => 'ixi_mensual'], function () {
            Route::get('excel_all/{periodo}', 'IxiMensualController@excel_all');
            Route::get('excel/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@excel');
            Route::get('pdf/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@pdf');
            Route::post('autorizar/{periodo}/{codigo}/{tipsum}', 'IxiMensualController@autorizar');
        });

        // Request associated to 'Reporte consumo total por mes farmacia'
        Route::group(['prefix' => 'consumo_total_mes_farmacia'], function () {
            Route::get('download/{mes}/{anio}', 'ReporteConsumoMensualizadoFarmaciaController@download');
        });

        //RECETAS DIARIAS EMITIDAS
        Route::get('recetas', 'RecetaDiariaController@index');
        Route::get('recetas/export/{format}', 'RecetaDiariaController@export');
        Route::group(['prefix' => 'recetas'], function () {
            // Route::get('/', 'RecetaDiariaController@records');
            // Route::get('records', 'RecetaDiariaController@records');
            // Route::get('filter', 'RecetaDiariaController@filters');
            // Route::get('{type}', 'RecetaDiariaController@donwload');
            Route::post('notificacionVencidos', 'RecetaDiariaController@movimientosVencidos');
        });

        //KARDEX
        Route::get('kardex', 'KardexController@index');
        Route::get('kardex/export/{format}', 'KardexController@export');
        //PRODUCTOS VENCIDOS
        Route::get('producto-vencido', 'ProductoVencidoController@index');
        Route::get('producto-vencido/export/{format}', 'ProductoVencidoController@export');
        //DEVOLUCION-PACIENTES
        Route::get('devoluciones-paciente', 'DevolucionPacienteController@index');
        Route::get('devoluciones-paciente/export/{format}', 'DevolucionPacienteController@export');
        //Saldos Calc
        Route::get('saldos', 'SaldoLoteCalcController@index');
        Route::get('saldos/export/{format}', 'SaldoLoteCalcController@export');
        //conceptos
        Route::get('conceptos', 'ConceptoController@index');
        //informe de consumo integrado
        Route::get('informe-consumo-integrado', 'InformeConsumoIntegradoController@index');
        Route::get('informe-consumo-integrado/export/{format}', 'InformeConsumoIntegradoController@export');
        //ici pecoseo
        Route::get('ici-pecoseo', 'ICIPecoseoController@index');
        Route::get('ici-pecoseo/export/{format}', 'ICIPecoseoController@export');
    });

    //MOVIMIENTOS DETALLADOS DE LOS PRODUCTOS DE FARMACIA
    Route::apiResource('movimientos', 'Reportes\MovimientoController')->only(['index'])->parameters(['movimientos' => 'movimientos']);
    Route::get('movimientos/export/{format}', 'Reportes\MovimientoController@export');
    Route::post('movimientos/notificacionVencidos', 'Reportes\MovimientoController@movimientosVencidos');
    // Route::group(['prefix' => 'movimientos', 'namespace' => 'Reportes'], function () {
    //     Route::get('records', 'MovimientoController@records');
    //     Route::get('filter', 'MovimientoController@filters');
    //     Route::get('{type}', 'MovimientoController@donwload');
    // });

    Route::apiResource('venta', 'VentaController')->only(['index', 'show', 'store', 'destroy'])->parameters(['venta' => 'venta']);
    Route::get('venta/{venta}/ticket', 'VentaController@ticket');
    Route::get('venta/export/{format}', 'VentaController@export');
    Route::apiResource('preventa', 'PreventaController')->only(['index', 'show', 'update', 'destroy'])->parameters(['preventa' => 'preventa']);
    Route::get('preventa/{preventa}/ticket', 'PreventaController@ticket');
    Route::apiResource('inventario', 'InventarioController')->only(['index', 'show', 'store', 'destroy', 'destroyC', 'update'])->parameters(['inventario' => 'inventario']);
    Route::get('inventario/{inventario}/index', 'InventarioController@index');
    Route::get('detalle_del/{id}', 'InventarioController@detalle_del');
    Route::get('destroyD/{id}', 'InventarioController@destroyD');
    // Route::delete('farmacia/inventario/{id}', 'InventarioController@destroyC');
    //Route::get('inventario/{inventario}/update', 'InventarioController@update');

    Route::group(['prefix' => 'nota'], function () {
        //nota de ingreso
        Route::apiResource('ingreso', 'NotaIngresoController')->only(['index', 'show', 'store', 'destroy'])->parameters(['ingreso' => 'ingreso']);
        Route::get('ingreso/{ingreso}/{formato}', 'NotaIngresoController@export');
        Route::get('test/fix', 'NotaIngresoController@fix');
        //nota de salida
        Route::apiResource('salida', 'NotaSalidaController')->only(['index', 'show', 'store', 'destroy'])->parameters(['salida' => 'salida']);
        Route::get('salida/{salida}/{formato}', 'NotaSalidaController@export');
    });
    Route::group(['prefix' => 'almacen/nota'], function () {
        //nota de ingreso
        Route::apiResource('ingreso', 'NotaIngresoAlmController')->only(['index', 'show', 'store', 'destroy'])->parameters(['ingreso' => 'ingreso']);
        Route::get('ingreso/{ingreso}/{formato}', 'NotaIngresoAlmController@export');
        //nota de salida
        Route::apiResource('salida', 'NotaSalidaAlmController')->only(['index', 'show', 'store', 'destroy'])->parameters(['salida' => 'salida']);
        Route::get('salida/{salida}/{formato}', 'NotaSalidaAlmController@export');
    });
    //intervencion-sanitaria
    Route::apiResource('intervencion-sanitaria', 'IntervencionSanitariaController')
        ->only(['index', 'show', 'store', 'destroy'])
        ->parameters(['intervencion-sanitaria' => 'programa']);
    Route::get('intervencion-sanitaria/{salida}/{formato}', 'IntervencionSanitariaController@export');
    Route::apiResource('dependencia', 'DependenciaController')->only(['index', 'update', 'store', 'destroy'])->parameters(['dependencia' => 'dependencia']);
    Route::apiResource('almacen', 'FarmaciaController')->only(['index', 'update', 'store', 'destroy'])->parameters(['almacens' => 'almacens']);

    Route::apiResource('precio', 'PrecioController')->only(['index', 'update', 'store', 'destroy'])->parameters(['precios' => 'precios']);


    //donacion
    Route::apiResource('donacion', 'DonacionController')->only(['index', 'store', 'show', 'destroy'])->parameters(['donacion' => 'donacion']);
    Route::get('donacion/{salida}/{formato}', 'DonacionController@export');
    //herramientas

    Route::group(['prefix' => 'tools'], function () {
        Route::apiResource('regenerar', 'RegenerarController')->only(['index', 'store', 'show', 'update'])->parameters(['regenerar' => 'regenerar']);
        Route::get('fix-negativos', 'RegenerarController@fixNegativos');
        Route::get('fix-devoluciones', 'TestController@fix');
        Route::get('fix-registros-sanitarios', 'FixRegistroSanitarioController@fix');
        Route::get('test', 'TestController@test');
    });

    //digemid
    Route::group(['prefix' => 'digemid'], function () {
        Route::get('ici_diario', 'IciDiarioController@generar');
    });
    Route::apiResource('despachos', 'DespachosController')->only(['index', 'store']);
    Route::apiResource('hoja-devolucion', 'HojaDevolucionController')->only(['index', 'show', 'store', 'destroy'])->parameters(['hoja-devolucion' => 'devolucion']);
    Route::get('hoja-devolucion/{devolucion}/report', 'HojaDevolucionController@export');
    Route::get('hoja-devolucion/cuenta/{atencion}/', 'HojaDevolucionController@atencion');
});
