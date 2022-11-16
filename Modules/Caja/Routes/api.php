<?php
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
Route::group(['prefix' => 'caja'], function () {
    Route::post('buscar-comprobante', 'CajaController@buscarComprobante');
    Route::post('caja-aperturada', 'CajaController@getCajaAperturada');
    Route::post('registrar-notacredito', 'CajaController@registrarNotaCredito');
    Route::post('cajeros', 'ReporteCajaController@cajeros');
    Route::post('cajas', 'ReporteCajaController@cajas');
    Route::post('reportes/cajero', 'ReporteCajaController@reportes');
    Route::post('reportes/caja', 'ReporteCajaController@reportesCajaDiario');
});
