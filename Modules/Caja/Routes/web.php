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

Route::prefix('caja')->group(function() {

    Route::get('common', 'CommonController@index');
    Route::get('fix/detalles', 'FixController@detalles');
    Route::get('fix/detalles-list', 'FixController@detallesList');

    Route::name('caja.')->group( function () {
        Route::post('aperturar', 'CajaController@aperturarCaja');
        Route::get('cerrar', 'CajaController@cerrarCaja');
        Route::get('reporte_diario', 'ReporteCajaController@reporte_diario')->name('reporte_diario');
        Route::post('reporte_diario', 'ReporteCajaController@reporte_diario');
        Route::get('reporte_diario/{idCajaGestion}', 'ReporteCajaController@pdf_reporte_diario')->name('pdf_reporte_diario');
        Route::get('reporte_diario_cajero/{idCajaGestion}/{format_pdf}', 'ReporteCajaController@pdf_reporte_diario_cajero')->middleware('auth')->name('pdf_reporte_diario_cajero');
        Route::get('reporte_diario_caja/{idCaja}/{fecha}', 'ReporteCajaController@pdf_reporte_diario_caja')->middleware('auth')->name('pdf_reporte_diario_caja');
    });

    Route::group(['prefix' => 'comprobante/detalle'], function () {
        Route::get('filter', 'ComprobanteDetalleController@filter');
        Route::get('records', 'ComprobanteDetalleController@records');
        Route::get('excel', 'ComprobanteDetalleController@excel');
        Route::get('pdf', 'ComprobanteDetalleController@pdf');
    });

    Route::group(['prefix' => 'gestion'], function () {
        Route::get('document', 'GestionController@document');
        Route::get('filter', 'GestionController@filter');
        Route::get('records', 'GestionController@records');
    });

    Route::group(['prefix' => 'document'], function () {
        Route::get('print/{doc}/{format}', 'GestionController@document');
        Route::post('store', 'DocumentController@store');
        Route::post('registrar-notacredito', 'NotaCreditoController@store');
        Route::get('nota-credito/{devolucion}/{format}', 'NotaCreditoController@formato');
    });

    Route::apiResource('fact-control', 'FactControlController')->only(['index', 'show','store']);
});

